<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get existing resource
$stmt = $pdo->prepare(
    'SELECT * FROM Resource WHERE ResourceID = :id'
);

$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

$errors = [];

$title = $resource['Title'];
$url = $resource['URL'];
$courseId = (int)$resource['CourseID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $url = trim($_POST['url'] ?? '');

    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must not exceed 100 characters.';
    }

    if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)
        || mb_strlen($url) > 255) {
        $errors[] = 'Please enter a valid URL.';
    }

    if ($courseId === false || $courseId < 1) {
        $errors[] = 'Please choose a valid course.';
    } else {

        $check = $pdo->prepare(
            'SELECT COUNT(*) FROM Course WHERE CourseID = :id'
        );

        $check->execute(['id' => $courseId]);

        if (!$check->fetchColumn()) {
            $errors[] = 'Selected course does not exist.';
        }
    }

    // Image upload
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload failed.';

        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'Image must not exceed 2 MB.';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // Save new image
    if (!$errors && $mime !== null) {

        $thumbnailFile = bin2hex(random_bytes(16))
                       . '.' . $allowed[$mime];

        $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;

        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'Image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    // Update database
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'UPDATE Resource
                 SET Title = :title,
                     URL = :url,
                     CourseID = :course,
                     ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
                 WHERE ResourceID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'url' => $url,
                'course' => $courseId,
                'thumbnail' => $thumbnailFile,
                'id' => $id
            ]);

            // Delete old image after successful update
            if ($thumbnailFile !== null &&
                !empty($resource['ThumbnailFile'])) {

                $oldPath = __DIR__ . '/uploads/'
                         . basename($resource['ThumbnailFile']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath);
            }

            error_log($e->getMessage());
            $errors[] = 'Resource could not be updated.';
        }
    }
}

// Get courses
$courses = $pdo->query(
    'SELECT CourseID, CourseName FROM Course ORDER BY CourseName'
)->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Resource - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>EduSpace</h1>
    <p>Edit Learning Resource</p>
</header>

<main class="form-container">

    <h2>Edit Resource</h2>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label for="title">Title</label>

        <input type="text" id="title" name="title"
               value="<?php echo htmlspecialchars($title); ?>"
               required>

        <label for="url">Resource URL</label>

        <input type="url" id="url" name="url"
               value="<?php echo htmlspecialchars($url); ?>"
               required>

        <label for="course_id">Course</label>

        <select id="course_id" name="course_id" required>

            <?php foreach ($courses as $c): ?>

                <option value="<?php echo (int)$c['CourseID']; ?>"
                    <?php echo (string)$c['CourseID'] === (string)$courseId ? 'selected' : ''; ?>>

                    <?php echo htmlspecialchars($c['CourseName']); ?>

                </option>

            <?php endforeach; ?>

        </select>

        <p>Current image:</p>

        <?php if (!empty($resource['ThumbnailFile'])): ?>

            <img class="resource-image"
                 src="uploads/<?php echo rawurlencode($resource['ThumbnailFile']); ?>"
                 alt="Current resource image">

        <?php else: ?>

            <p>No image uploaded.</p>

        <?php endif; ?>

        <label for="file">Choose a new image (optional)</label>

        <input type="file" id="file" name="file"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit">Save Changes</button>

        <a href="index.php">Cancel</a>

    </form>

</main>

</body>
</html>
