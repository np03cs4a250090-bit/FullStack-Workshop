<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$errors = [];
$title = '';
$url = '';
$courseId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    // Validate title
    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must not exceed 100 characters.';
    }

    // Validate URL
    if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)
        || mb_strlen($url) > 255) {
        $errors[] = 'Please enter a valid URL.';
    }

    // Validate course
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

    // Image upload settings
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

    // Validate image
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

    // Save image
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

    // Insert into database
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO Resource
                (Title, URL, CourseID, ThumbnailFile)
                VALUES (:title, :url, :course, :thumbnail)'
            );

            $stmt->execute([
                'title' => $title,
                'url' => $url,
                'course' => $courseId,
                'thumbnail' => $thumbnailFile
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath);
            }

            error_log($e->getMessage());
            $errors[] = 'Resource could not be saved.';
        }
    }
}

// Get courses for dropdown
$courses = $pdo->query(
    'SELECT CourseID, CourseName FROM Course ORDER BY CourseName'
)->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Resource - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>EduSpace</h1>
    <p>Add Learning Resource</p>
</header>

<main class="form-container">

    <h2>Add New Resource</h2>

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

            <option value="">Choose a course</option>

            <?php foreach ($courses as $c): ?>

                <option value="<?php echo (int)$c['CourseID']; ?>"
                    <?php echo (string)$c['CourseID'] === (string)$courseId ? 'selected' : ''; ?>>

                    <?php echo htmlspecialchars($c['CourseName']); ?>

                </option>

            <?php endforeach; ?>

        </select>

        <label for="file">
            Image (JPG, PNG or WEBP, maximum 2 MB)
        </label>

        <input type="file" id="file" name="file"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit">Add Resource</button>

        <a href="index.php">Back to Home</a>

    </form>

</main>

</body>
</html>
