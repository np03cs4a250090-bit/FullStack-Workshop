<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Find resource
$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, ThumbnailFile
     FROM Resource
     WHERE ResourceID = :id'
);

$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $del = $pdo->prepare(
            'DELETE FROM Resource WHERE ResourceID = :id'
        );

        $del->execute(['id' => $id]);

        // Remove uploaded image
        if (!empty($resource['ThumbnailFile'])) {

            $path = __DIR__ . '/uploads/'
                  . basename($resource['ThumbnailFile']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = 'Resource could not be deleted.';
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Resource - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>EduSpace</h1>
    <p>Delete Learning Resource</p>
</header>

<main class="form-container">

    <h2>Confirm Deletion</h2>

    <?php if ($error): ?>

        <p class="errors">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php endif; ?>

    <p>
        Are you sure you want to delete
        <strong>
            <?php echo htmlspecialchars($resource['Title']); ?>
        </strong>?
    </p>

    <form method="post">

        <button type="submit">Yes, Delete</button>

        <a href="index.php">Cancel</a>

    </form>

</main>

</body>
</html>
