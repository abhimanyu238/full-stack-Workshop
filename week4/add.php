<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/validate.php';

// Lists for the two drop-downs
$types   = $pdo->query('SELECT TypeID, TypeName FROM ResourceType ORDER BY TypeName')->fetchAll();
$courses = $pdo->query('SELECT CourseID, Title FROM Course ORDER BY Title')->fetchAll();

$errors = [];
$data = [
    'title' => '', 'description' => '', 'filePath' => '',
    'typeInput' => '', 'courseInput' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = validateResource($pdo, $_POST);

    // Secure image upload (saved only when there are no errors)
    [$imageFile, $imagePath] = handleImageUpload($_FILES['file'] ?? null, $errors);

    // Save to the database
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Resource (Title, Description, FilePath, CourseID, TypeID, ResourceImage)
                 VALUES (:title, :description, :filepath, :course, :type, :image)'
            );
            $stmt->execute([
                'title'       => $data['title'],
                'description' => $data['description'] === '' ? null : $data['description'],
                'filepath'    => $data['filePath'] === '' ? null : $data['filePath'],
                'course'      => $data['courseId'],   // NULL when no course was chosen
                'type'        => $data['typeId'],
                'image'       => $imageFile,          // NULL when no file was chosen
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

$pageTitle  = 'Add Resource - LearnNest';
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
