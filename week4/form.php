<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label for="title">Title</label>
    <input type="text" id="title" name="title"
           value="<?= htmlspecialchars($title) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="3"><?= htmlspecialchars($description) ?></textarea>

    <label for="type_id">Type</label>
    <select id="type_id" name="type_id">
        <option value="">Choose a type</option>
        <?php foreach ($types as $type): ?>
            <option value="<?= (int) $type['TypeID'] ?>"
                <?= (string) $typeInput === (string) $type['TypeID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($type['TypeName']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="course_id">Course (optional)</label>
    <select id="course_id" name="course_id">
        <option value="">No course</option>
        <?php foreach ($courses as $course): ?>
            <option value="<?= (int) $course['CourseID'] ?>"
                <?= (string) $courseInput === (string) $course['CourseID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($course['Title']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php if (isset($record) && !empty($record['FilePath'])): ?>
        <p>Current file: <a href="<?= htmlspecialchars($record['FilePath']) ?>"><?= htmlspecialchars(basename($record['FilePath'])) ?></a></p>
    <?php endif; ?>

    <label for="file">File (JPG, PNG, WEBP, PDF, MP3 or MP4, maximum 5 MB)</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp,application/pdf,audio/mpeg,video/mp4">

    <button type="submit"><?= htmlspecialchars($buttonText) ?></button>
    <a href="index.php">Cancel</a>
</form>
