<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, Description, FilePath, CourseID, TypeID
     FROM Resource WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$types   = $pdo->query('SELECT TypeID, TypeName FROM ResourceType ORDER BY TypeName')->fetchAll();
$courses = $pdo->query('SELECT CourseID, Title FROM Course ORDER BY Title')->fetchAll();

$errors      = [];
$title       = $record['Title'];
$description = $record['Description'] ?? '';
$typeInput   = (string) $record['TypeID'];
$courseInput = (string) ($record['CourseID'] ?? '');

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
                'UPDATE Resource
                 SET Title = :title,
                     Description = :description,
                     CourseID = :course,
                     TypeID = :type,
                     FilePath = COALESCE(:filepath, FilePath)
                 WHERE ResourceID = :id'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description === '' ? null : $description,
                'course'      => $courseId,
                'type'        => $typeId,
                'filepath'    => $filePath,
                'id'          => $id,
            ]);

            if ($filePath !== null) {
                deleteUploadedFile($record['FilePath']);
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            deleteUploadedFile($filePath);
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle  = 'Edit Resource';
$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>

        <section>
            <h2>Edit Resource</h2>
            <?php require __DIR__ . '/form.php'; ?>
        </section>

<?php require __DIR__ . '/footer.php'; ?>
