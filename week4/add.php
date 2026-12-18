<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$types   = $pdo->query('SELECT TypeID, TypeName FROM ResourceType ORDER BY TypeName')->fetchAll();
$courses = $pdo->query('SELECT CourseID, Title FROM Course ORDER BY Title')->fetchAll();

$errors      = [];
$title       = '';
$description = '';
$typeInput   = '';
$courseInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $typeInput   = trim($_POST['type_id'] ?? '');
    $courseInput = trim($_POST['course_id'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required (maximum 150 characters).';
    }
    if (mb_strlen($description) > 255) {
        $errors[] = 'Description can be at most 255 characters.';
    }

    $typeId = filter_var($typeInput, FILTER_VALIDATE_INT);
    if ($typeId === false) {
        $errors[] = 'Please choose a type.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM ResourceType WHERE TypeID = :id');
        $check->execute(['id' => $typeId]);
        if ((int) $check->fetchColumn() === 0) {
            $errors[] = 'That type does not exist.';
        }
    }

    $courseId = null;
    if ($courseInput !== '') {
        $courseId = filter_var($courseInput, FILTER_VALIDATE_INT);
        if ($courseId === false) {
            $errors[] = 'Please choose a valid course.';
        } else {
            $check = $pdo->prepare('SELECT COUNT(*) FROM Course WHERE CourseID = :id');
            $check->execute(['id' => $courseId]);
            if ((int) $check->fetchColumn() === 0) {
                $errors[] = 'That course does not exist.';
            }
        }
    }

    $upload   = handleUpload($_FILES['file'] ?? null, $errors);
    $filePath = null;
    if (!$errors && $upload !== null) {
        $filePath = storeUpload($upload, $errors);
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Resource (Title, Description, FilePath, CourseID, TypeID)
                 VALUES (:title, :description, :filepath, :course, :type)'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description === '' ? null : $description,
                'filepath'    => $filePath,
                'course'      => $courseId,
                'type'        => $typeId,
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            deleteUploadedFile($filePath);
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle  = 'Add Resource';
$buttonText = 'Add';
require __DIR__ . '/header.php';
?>

        <section>
            <h2>Add Resource</h2>
            <?php require __DIR__ . '/form.php'; ?>
        </section>

<?php require __DIR__ . '/footer.php'; ?>
