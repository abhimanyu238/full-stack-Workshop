<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

// Get the id from the URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Load the record
$stmt = $pdo->prepare('SELECT ResourceID, Title, ResourceImage FROM Resource WHERE ResourceID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';

// Delete only when the form is sent with POST (never with a plain link)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Resource WHERE ResourceID = :id');
        $del->execute(['id' => $id]);

        // Remove the image file after the DELETE
        if (!empty($record['ResourceImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['ResourceImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php#resources');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}

$pageTitle = 'Delete Resource - LearnNest';
require __DIR__ . '/header.php';
?>

    <section class="band">
        <div class="container narrow">
            <h2>Delete Resource</h2>

            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <p>Are you sure you want to delete
               <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>

            <form method="post" class="form-actions">
                <button type="submit" class="button danger">Yes, delete</button>
                <a href="index.php#resources">Cancel</a>
            </form>
        </div>
    </section>

<?php require __DIR__ . '/footer.php'; ?>
