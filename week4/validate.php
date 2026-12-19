<?php
// Shared by add.php and edit.php, so the rules are written only once.

// Checks the text fields, the type and the course. Returns [$data, $errors].
function validateResource(PDO $pdo, array $post): array
{
    $errors = [];
    $data = [
        'title'       => trim($post['title'] ?? ''),
        'description' => trim($post['description'] ?? ''),
        'filePath'    => trim($post['file_path'] ?? ''),
        'typeInput'   => trim($post['type_id'] ?? ''),
        'courseInput' => trim($post['course_id'] ?? ''),
        'typeId'      => null,
        'courseId'    => null,
    ];

    // Text fields (lengths match the VARCHAR columns)
    if ($data['title'] === '' || mb_strlen($data['title']) > 150) {
        $errors[] = 'Title is required (maximum 150 characters).';
    }
    if (mb_strlen($data['description']) > 255) {
        $errors[] = 'Description must be 255 characters or fewer.';
    }

    // Link / embed address is optional, but if it is there it must be a safe https link
    if ($data['filePath'] !== '') {
        $scheme = strtolower((string) parse_url($data['filePath'], PHP_URL_SCHEME));
        if (mb_strlen($data['filePath']) > 255
            || filter_var($data['filePath'], FILTER_VALIDATE_URL) === false
            || $scheme !== 'https') {
            $errors[] = 'Link must be a full https:// address (maximum 255 characters).';
        }
    }

    // Resource type is required and must exist
    $typeId = filter_var($data['typeInput'], FILTER_VALIDATE_INT);
    if ($typeId === false) {
        $errors[] = 'Please choose a resource type.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM ResourceType WHERE TypeID = :id');
        $check->execute(['id' => $typeId]);
        if ((int) $check->fetchColumn() === 0) {
            $errors[] = 'That resource type does not exist.';
        } else {
            $data['typeId'] = $typeId;
        }
    }

    // Course is optional (CourseID can be NULL), but if one is chosen it must exist
    if ($data['courseInput'] !== '') {
        $courseId = filter_var($data['courseInput'], FILTER_VALIDATE_INT);
        if ($courseId === false) {
            $errors[] = 'Please choose a valid course.';
        } else {
            $check = $pdo->prepare('SELECT COUNT(*) FROM Course WHERE CourseID = :id');
            $check->execute(['id' => $courseId]);
            if ((int) $check->fetchColumn() === 0) {
                $errors[] = 'That course does not exist.';
            } else {
                $data['courseId'] = $courseId;
            }
        }
    }

    return [$data, $errors];
}

// Checks the uploaded image and saves it in uploads/ under a random name.
// Returns [$imageFile, $imagePath]; both are null when no image was sent.
// $errors is passed by reference: the file is only saved if there are no errors at all.
function handleImageUpload(?array $file, array &$errors): array
{
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            // Check the real content of the file, not its name
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    return [$imageFile, $imagePath];
}
