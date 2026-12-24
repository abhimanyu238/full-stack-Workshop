<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/validate.php';

// Get dropdown lists
$types = $pdo->query(
    'SELECT TypeID, TypeName FROM ResourceType ORDER BY TypeName'
)->fetchAll();

$courses = $pdo->query(
    'SELECT CourseID, Title FROM Course ORDER BY Title'
)->fetchAll();

$errors = [];

$data = [
    'title' => '',
    'description' => '',
    'filePath' => '',
    'typeInput' => '',
    'courseInput' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    [$data, $errors] = validateResource($pdo, $_POST);

    // Handle uploaded image
    [$imageFile, $imagePath] = handleImageUpload(
        $_FILES['file'] ?? null,
        $errors
    );

    if (!$errors) {
        try {

            // Use FilePath for the link or uploaded image
            $finalPath = $data['filePath'] !== ''
                ? $data['filePath']
                : $imageFile;

            $stmt = $pdo->prepare(
                'INSERT INTO Resource
                (Title, Description, FilePath, CourseID, TypeID)
                VALUES
                (:title, :description, :filepath, :course, :type)'
            );

            $stmt->execute([
                'title' => $data['title'],

                'description' => $data['description'] === ''
                    ? null
                    : $data['description'],

                'filepath' => $finalPath ?: null,

                'course' => $data['courseId'],

                'type' => $data['typeId'],
            ]);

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

$pageTitle = 'Add Resource - LearnNest';
$buttonText = 'Add';

require __DIR__ . '/header.php';
?>

<section class="band">
    <div class="container narrow">
        <h2>Add Resource</h2>

        <?php require __DIR__ . '/resource_form.php'; ?>
    </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>

