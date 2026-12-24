<?php
// The form used by add.php and edit.php.
// Variables needed: $errors, $data, $types, $courses, $buttonText. (edit.php also has $record.)
?>
<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="crud-form">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" maxlength="150"
           value="<?= htmlspecialchars($data['title']) ?>">

    <label for="description">Description (optional)</label>
    <textarea id="description" name="description" rows="3" maxlength="255"><?= htmlspecialchars($data['description']) ?></textarea>

    <label for="type_id">Type</label>
    <select id="type_id" name="type_id">
        <option value="">Choose a type</option>
        <?php foreach ($types as $type): ?>
            <option value="<?= (int) $type['TypeID'] ?>"
                <?= (string) $data['typeInput'] === (string) $type['TypeID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($type['TypeName']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="course_id">Course (optional)</label>
    <select id="course_id" name="course_id">
        <option value="">No course</option>
        <?php foreach ($courses as $course): ?>
            <option value="<?= (int) $course['CourseID'] ?>"
                <?= (string) $data['courseInput'] === (string) $course['CourseID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($course['Title']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="file_path">Link or embed address (optional, https only)</label>
    <input type="text" id="file_path" name="file_path" maxlength="255"
           placeholder="https://www.youtube.com/embed/..."
           value="<?= htmlspecialchars($data['filePath']) ?>">

    <?php if (isset($record) && !empty($record['ResourceImage'])): ?>
        <p>Current image:</p>
        <img class="preview" src="uploads/<?= rawurlencode($record['ResourceImage']) ?>"
             alt="Current image for <?= htmlspecialchars($record['Title']) ?>">
    <?php endif; ?>

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">

    <div class="form-actions">
        <button type="submit" class="button"><?= htmlspecialchars($buttonText) ?></button>
        <a href="index.php#resources">Cancel</a>
    </div>
</form>
