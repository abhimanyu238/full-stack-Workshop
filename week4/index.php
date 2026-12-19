<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

// ---------- Courses (Week 3 table): replaces the Week 2 hard-coded array ----------
$stmt = $pdo->prepare(
    'SELECT c.CourseID, c.Title, c.Description, c.ImagePath, c.ImageAlt,
            c.LengthWeeks, c.CourseLink, l.LevelName
     FROM Course c
     INNER JOIN Level l ON c.LevelID = l.LevelID
     ORDER BY c.CourseID'
);
$stmt->execute();

// Same shape as the Week 2 array, so the Week 2 functions work without any change
$featuredCourses = [];
foreach ($stmt->fetchAll() as $row) {
    $featuredCourses[] = [
        "title"       => $row['Title'],
        "description" => $row['Description'] ?? '',
        "image"       => $row['ImagePath'] ?? '',
        "alt"         => $row['ImageAlt'] ?? '',
        "category"    => ["Level" => $row['LevelName'], "Length" => (int) $row['LengthWeeks']],
        "link"        => $row['CourseLink'] ?? '#'
    ];
}

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

// ---------- Resources (main table): search + filter + pagination ----------
$search = trim($_GET['q'] ?? '');
$filter = filter_var($_GET['filter'] ?? '', FILTER_VALIDATE_INT);
if ($filter === false || $filter < 1) {
    $filter = '';
}
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

$where  = [];
$params = [];
if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . addcslashes($search, '%_\\') . '%';
}
if ($filter !== '') {
    $where[] = 'r.TypeID = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Resource r
              INNER JOIN ResourceType rt ON r.TypeID = rt.TypeID
              LEFT JOIN Course c ON r.CourseID = c.CourseID';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

$sql = 'SELECT r.ResourceID, r.Title, r.Description, r.FilePath, r.ResourceImage,
               rt.TypeName, c.Title AS CourseTitle'
     . $fromSql . $whereSql
     . ' ORDER BY r.ResourceID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$types = $pdo->query('SELECT TypeID, TypeName FROM ResourceType ORDER BY TypeName')->fetchAll();

// ---------- Watch & Listen: video and audio resources ----------
$media = $pdo->query(
    "SELECT r.Title, r.Description, r.FilePath, rt.TypeName
     FROM Resource r INNER JOIN ResourceType rt ON r.TypeID = rt.TypeID
     WHERE rt.TypeName IN ('Video', 'Audio') AND r.FilePath IS NOT NULL
     ORDER BY rt.TypeName DESC, r.ResourceID"
)->fetchAll();

// ---------- Study Materials box: notes, cheat sheets and guides ----------
$notes = $pdo->query(
    "SELECT r.Title
     FROM Resource r INNER JOIN ResourceType rt ON r.TypeID = rt.TypeID
     WHERE rt.TypeName IN ('Notes', 'Cheat Sheet', 'Guide')
     ORDER BY r.ResourceID LIMIT 5"
)->fetchAll();

$pageTitle = 'LearnNest - Student Learning Resources';
require __DIR__ . '/header.php';
?>

    <section class="hero" id="welcome">
        <div class="container hero-inner">
            <div class="hero-text">
                <h2>Learn web development, one step at a time</h2>
                <p>Courses, notes, videos and some music to study to. Made for students who are just starting out.</p>
                <a class="button" href="#courses">See the courses</a>
            </div>
            <figure>
                <img src="<?= $imageFolder ?>banner.png" alt="Green hills and a sun with a stack of colorful books in front">
            </figure>
        </div>
    </section>

    <section class="band" id="courses">
        <div class="container">
            <h2>All Courses</h2>
            <p class="intro">Pick any course to start. Every course is made for beginners.</p>

            <div class="course-list">
                <?php if (!$featuredCourses): ?>
                    <p>No records found.</p>
                <?php endif; ?>
                <?php foreach ($featuredCourses as $course): ?>
                    <article class="course">
                        <h3><?= htmlspecialchars($course["title"]) ?></h3>
                        <p><?= htmlspecialchars($course["description"]) ?></p>
                        <div class="pic"><img src="<?= $imageFolder . rawurlencode($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>"></div>
                        <span class="tag"><?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
                        <a class="open" href="<?= htmlspecialchars($course["link"]) ?>" target="_blank" rel="noopener">Open course</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="band grey" id="beginner">
        <div class="container">
            <h2>Beginner Courses</h2>
            <p class="intro">Never written any code before? Start with these.</p>

            <div class="course-list">
                <?php if (!$beginnerCourses): ?>
                    <p>No records found.</p>
                <?php endif; ?>
                <?php foreach ($beginnerCourses as $course): ?>
                    <article class="course">
                        <h3><?= htmlspecialchars($course["title"]) ?></h3>
                        <p><?= htmlspecialchars($course["description"]) ?></p>
                        <div class="pic"><img src="<?= $imageFolder . rawurlencode($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>"></div>
                        <span class="tag"><?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
                        <a class="open" href="<?= htmlspecialchars($course["link"]) ?>" target="_blank" rel="noopener">Open course</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="band" id="glance">
        <div class="container">
            <h2>Course at a glance</h2>
            <div class="glance-box">
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total">Total study time: <?= $totalWeeks ?> weeks</p>
            </div>
        </div>
    </section>

    <section class="band grey" id="news">
        <div class="container">
            <h2>Around LearnNest</h2>

            <div class="three-boxes">
                <article class="box">
                    <h3>News</h3>
                    <ul>
                        <li><strong>Mon:</strong> New HTML lesson added</li>
                        <li><strong>Wed:</strong> Study group meets at 2 PM</li>
                        <li><strong>Fri:</strong> Workshop deadline</li>
                    </ul>
                </article>

                <article class="box">
                    <h3>Helpful Links</h3>
                    <ul>
                        <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
                        <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
                        <li><a href="https://www.php.net/manual/en/" target="_blank" rel="noopener">PHP Manual</a></li>
                        <li><a href="https://github.com/" target="_blank" rel="noopener">GitHub</a></li>
                    </ul>
                </article>

                <article class="box">
                    <h3>Tip of the Day</h3>
                    <p>Type the code yourself instead of copying it. You will remember more.</p>
                    <div class="pic small"><img src="<?= $imageFolder ?>tips.png" alt="A sign that says Tip of the Day"></div>
                </article>
            </div>
        </div>
    </section>

    <section class="band" id="materials">
        <div class="container">
            <h2>Study Materials</h2>

            <div class="two-boxes">
                <article class="box">
                    <h3>Notes and Cheat Sheets</h3>
                    <p>Short notes you can read quickly before class or a test.</p>
                    <ul>
                        <?php foreach ($notes as $note): ?>
                            <li><?= htmlspecialchars($note['Title']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p><a href="#resources">See all resources</a></p>
                    <div class="pic small"><img src="<?= $imageFolder ?>notes.jpg" alt="A notebook with handwritten study notes next to a pencil case"></div>
                </article>

                <article class="box">
                    <h3>Join a Study Group</h3>
                    <p>Learning with others makes hard topics easier. To join:</p>
                    <ol>
                        <li>Pick a topic you want to learn</li>
                        <li>Come to the weekly meeting</li>
                        <li>Share what you built</li>
                    </ol>
                    <div class="pic small"><img src="<?= $imageFolder ?>group.jpg" alt="Study Group logo with three people wearing graduation caps"></div>
                </article>
            </div>
        </div>
    </section>

    <section class="band grey" id="resources">
        <div class="container">
            <h2>All Resources</h2>
            <p class="intro">Search the resources, filter by type, or add your own.</p>

            <form method="get" action="index.php#resources" class="search-form">
                <input type="search" name="q" placeholder="Search by title"
                       value="<?= htmlspecialchars($search) ?>">

                <select name="filter">
                    <option value="">All types</option>
                    <?php foreach ($types as $type): ?>
                        <option value="<?= (int) $type['TypeID'] ?>"
                            <?= (string) $filter === (string) $type['TypeID'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($type['TypeName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="button">Search</button>
                <a href="index.php#resources">Reset</a>
                <a class="button add-link" href="add.php">+ Add Resource</a>
            </form>

            <p class="result-count"><?= $totalRecords ?> resource(s) found</p>

            <section class="resource-grid course-list">
                <?php if (!$rows): ?>
                    <p>No records found.</p>
                <?php endif; ?>
                <?php foreach ($rows as $row): ?>
                    <article class="card course">
                        <h3><?= htmlspecialchars($row['Title']) ?></h3>
                        <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>
                        <?php if (!empty($row['ResourceImage'])): ?>
                            <div class="pic"><img src="uploads/<?= rawurlencode($row['ResourceImage']) ?>"
                                 alt="Image for <?= htmlspecialchars($row['Title']) ?>"></div>
                        <?php endif; ?>
                        <span class="tag"><?= htmlspecialchars($row['TypeName']) ?><?php if (!empty($row['CourseTitle'])): ?> &middot; Course: <?= htmlspecialchars($row['CourseTitle']) ?><?php endif; ?></span>
                        <?php if (!empty($row['FilePath'])): ?>
                            <a class="open link" href="<?= htmlspecialchars($row['FilePath']) ?>" target="_blank" rel="noopener">Open link</a>
                        <?php endif; ?>
                        <p class="actions">
                            <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a>
                            <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
                        </p>
                    </article>
                <?php endforeach; ?>
            </section>

            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php
                    for ($i = 1; $i <= $totalPages; $i++) {
                        $linkParams = ['page' => $i];
                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }
                        if ($filter !== '') {
                            $linkParams['filter'] = $filter;
                        }
                        $url = 'index.php?' . http_build_query($linkParams) . '#resources';

                        if ($i === $page) {
                            echo '<span class="current">' . $i . '</span> ';
                        } else {
                            echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
                        }
                    }
                    ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="band" id="watch-listen">
        <div class="container">
            <h2>Watch &amp; Listen</h2>

            <div class="two-boxes">
                <?php if (!$media): ?>
                    <p>No records found.</p>
                <?php endif; ?>
                <?php foreach ($media as $item): ?>
                    <article class="box">
                        <h3><?= htmlspecialchars($item['Title']) ?></h3>
                        <p><?= htmlspecialchars($item['Description'] ?? '') ?></p>
                        <?php if (canEmbed($item['FilePath'])): ?>
                            <?php if ($item['TypeName'] === 'Video'): ?>
                                <div class="video-box">
                                    <iframe src="<?= htmlspecialchars($item['FilePath']) ?>" title="<?= htmlspecialchars($item['Title']) ?>" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                </div>
                            <?php else: ?>
                                <iframe class="audio-box" src="<?= htmlspecialchars($item['FilePath']) ?>" title="<?= htmlspecialchars($item['Title']) ?>" scrolling="no"></iframe>
                            <?php endif; ?>
                        <?php else: ?>
                            <p><a class="open" href="<?= htmlspecialchars($item['FilePath']) ?>" target="_blank" rel="noopener">Open link</a></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require __DIR__ . '/footer.php'; ?>
