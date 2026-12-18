<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = filter_var($_GET['filter'] ?? '', FILTER_VALIDATE_INT);
if ($filter === false || $filter < 1) {
    $filter = '';
}
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 3;

$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'r.TypeID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Resource r
              INNER JOIN ResourceType t ON r.TypeID = t.TypeID
              LEFT JOIN Course c ON r.CourseID = c.CourseID';

$columns = "r.ResourceID, r.Title AS title, r.Description AS description,
            r.FilePath AS filepath, t.TypeName AS type,
            COALESCE(c.Title, 'No course') AS course";

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

$sql = 'SELECT ' . $columns . $fromSql . $whereSql
     . ' ORDER BY r.ResourceID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$allResources = $pdo->query('SELECT ' . $columns . $fromSql . ' ORDER BY r.ResourceID')->fetchAll();
$types = $pdo->query('SELECT TypeID, TypeName FROM ResourceType ORDER BY TypeName')->fetchAll();

$guideResources    = getResourcesByType($allResources, 'Guide');
$resourceSummaries = getResourceSummaries($allResources);
$totalResources    = count($allResources);

function renderResources($resources)
{
    if (!$resources) {
        echo '<p>No records found.</p>';
        return;
    }
    foreach ($resources as $resource) {
        echo '<article class="card">';
        if (!empty($resource['filepath'])) {
            $src  = htmlspecialchars($resource['filepath']);
            $kind = fileKind($resource['filepath']);
            if ($kind === 'image') {
                echo '<img src="' . $src . '" alt="' . htmlspecialchars($resource['title']) . '">';
            } elseif ($kind === 'video') {
                echo '<video controls src="' . $src . '"></video>';
            } elseif ($kind === 'audio') {
                echo '<audio controls src="' . $src . '"></audio>';
            } else {
                echo '<p><a href="' . $src . '">Open file</a></p>';
            }
        }
        echo '<h3>' . htmlspecialchars($resource['title']) . '</h3>';
        echo '<p>' . htmlspecialchars($resource['description'] ?? '') . '</p>';
        echo '<span class="tag">' . htmlspecialchars($resource['type']) . ' - ' . htmlspecialchars($resource['course']) . '</span>';
        echo '<p class="actions">';
        echo '<a href="edit.php?id=' . (int) $resource['ResourceID'] . '">Edit</a>';
        echo '<a href="delete.php?id=' . (int) $resource['ResourceID'] . '">Delete</a>';
        echo '</p>';
        echo '</article>';
    }
}

$pageTitle = 'LearnHub - Resources';
require __DIR__ . '/header.php';
?>

        <section id="resources">
            <h2>Resources</h2>

            <form method="get" action="index.php" class="search-form">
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

                <button type="submit">Search</button>
                <a href="index.php">Reset</a>
            </form>

            <p><?= $totalRecords ?> resource(s) found</p>

            <div class="cards">
                <?php renderResources($rows); ?>
            </div>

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
                        $url = 'index.php?' . http_build_query($linkParams);

                        if ($i === $page) {
                            echo '<span class="current">' . $i . '</span> ';
                        } else {
                            echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
                        }
                    }
                    ?>
                </div>
            <?php endif; ?>
        </section>

        <section id="guides">
            <h2>Guides</h2>
            <div class="cards">
                <?php renderResources($guideResources); ?>
            </div>
        </section>

        <section id="glance">
            <h2>Resources at a glance</h2>
            <ul>
                <?php foreach ($resourceSummaries as $summary): ?>
                    <li><?= htmlspecialchars($summary) ?></li>
                <?php endforeach; ?>
            </ul>
            <p><strong>Total: <?= formatCount($totalResources) ?></strong></p>
        </section>

<?php require __DIR__ . '/footer.php'; ?>
