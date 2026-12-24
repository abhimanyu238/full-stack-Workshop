<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/validate.php';

// Get the id from the URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Load the record
$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, Description, FilePath, CourseID, TypeID, ResourceImage
     FROM Resource WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$types   = $pdo->query('SELECT TypeID, TypeName FROM ResourceType ORDER BY TypeName')->fetchAll();
$courses = $pdo->query('SELECT CourseID, Title FROM Course ORDER BY Title')->fetchAll();

// Start the form with the current values
$errors = [];
$data = [
    'title'       => $record['Title'],
    'description' => $record['Description'] ?? '',
    'filePath'    => $record['FilePath'] ?? '',
    'typeInput'   => (string) $record['TypeID'],
    'courseInput' => (string) ($record['CourseID'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = validateResource($pdo, $_POST);

    [$imageFile, $imagePath] = handleImageUpload($_FILES['file'] ?? null, $errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Resource
                 SET Title = :title,
                     Description = :description,
                     FilePath = :filepath,
                     CourseID = :course,
                     TypeID = :type,
                     ResourceImage = COALESCE(:image, ResourceImage)
                 WHERE ResourceID = :id'
            );
            $stmt->execute([
                'title'       => $data['title'],
                'description' => $data['description'] === '' ? null : $data['description'],
                'filepath'    => $data['filePath'] === '' ? null : $data['filePath'],
                'course'      => $data['courseId'],
                'type'        => $data['typeId'],
                'image'       => $imageFile,   // NULL keeps the current image
                'id'          => $id,
            ]);

            // Remove the old image file after the new one is saved
            if ($imageFile !== null && !empty($record['ResourceImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['ResourceImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php#resources');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle  = 'Edit Resource - LearnNest';
$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>

    <section class="band">
        <div class="container narrow">
            <h2>Edit Resource</h2>
            <?php require __DIR__ . '/resource_form.php'; ?>
        </div>
    </section>

<?php require __DIR__ . '/footer.php'; ?>
