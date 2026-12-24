<?php

require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

// Search
$q = trim($_GET['q'] ?? '');

// Course filter
$course = filter_var(
    $_GET['course'] ?? '',
    FILTER_VALIDATE_INT
);

if ($course === false || $course < 1) {
    $course = '';
}

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Get all courses for filter dropdown
$courseStmt = $pdo->query(
    'SELECT CourseID, CourseName
     FROM Course
     ORDER BY CourseName'
);

$courses = $courseStmt->fetchAll();

// Build search conditions
$where = [];
$params = [];

if ($q !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $q . '%';
}

if ($course !== '') {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $course;
}

$whereSQL = '';

if ($where) {
    $whereSQL = ' WHERE ' . implode(' AND ', $where);
}

// Count total records
$countSQL = "
    SELECT COUNT(*)
    FROM Resource r
    INNER JOIN Course c
    ON r.CourseID = c.CourseID
    $whereSQL
";

$countStmt = $pdo->prepare($countSQL);
$countStmt->execute($params);

$totalRecords = (int)$countStmt->fetchColumn();

// Calculate total pages
$totalPages = max(
    1,
    (int)ceil($totalRecords / $perPage)
);

// Keep requested page within valid range
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Get resources
$sql = "
    SELECT
        r.ResourceID,
        r.Title,
        r.URL,
        r.ThumbnailFile,
        c.CourseName
    FROM Resource r
    INNER JOIN Course c
    ON r.CourseID = c.CourseID
    $whereSQL
    ORDER BY r.ResourceID DESC
    LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($sql);

// Bind search parameters
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>EduSpace - Learning Resources</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<header>

    <h1>EduSpace</h1>

    <p>Your Gateway to Knowledge</p>

</header>

<nav>

    <a href="index.php">Home</a>

    <a href="index.php">Resources</a>

    <?php if (isset($_SESSION['user_id'])): ?>

        <span>
            Welcome,
            <?= htmlspecialchars($_SESSION['username']) ?>
        </span>

        <a href="add.php">Add Resource</a>

        <a href="logout.php">Logout</a>

    <?php else: ?>

        <a href="login.php">Login</a>

        <a href="register.php">Register</a>

    <?php endif; ?>

</nav>

<main>

    <section class="content">

        <h2>Learning Resources</h2>

        <p>
            Explore useful learning materials and educational resources.
        </p>

        <!-- Search and filter form -->

        <form method="get" action="index.php">

            <input
                type="text"
                name="q"
                placeholder="Search resources..."
                value="<?= htmlspecialchars($q) ?>"
            >

            <select name="course">

                <option value="">All Courses</option>

                <?php foreach ($courses as $c): ?>

                    <option
                        value="<?= (int)$c['CourseID'] ?>"
                        <?= (string)$course ===
                            (string)$c['CourseID']
                            ? 'selected'
                            : '' ?>
                    >

                        <?= htmlspecialchars($c['CourseName']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">Search</button>

            <a href="index.php">Clear</a>

        </form>

        <!-- Resource cards -->

        <div class="resource-grid">

            <?php if (count($resources) > 0): ?>

                <?php foreach ($resources as $resource): ?>

                    <article class="resource-card">

                        <?php if (!empty($resource['ThumbnailFile'])): ?>

                            <img
                                src="uploads/<?= htmlspecialchars(
                                    $resource['ThumbnailFile']
                                ) ?>"
                                alt="<?= htmlspecialchars(
                                    $resource['Title']
                                ) ?>"
                            >

                        <?php endif; ?>

                        <h3>
                            <?= htmlspecialchars($resource['Title']) ?>
                        </h3>

                        <p>
                            Course:
                            <?= htmlspecialchars($resource['CourseName']) ?>
                        </p>

                        <a
                            href="<?= htmlspecialchars($resource['URL']) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            View Resource
                        </a>

                        <?php if (isset($_SESSION['user_id'])): ?>

                            <p>
                                <a href="edit.php?id=<?= (int)$resource['ResourceID'] ?>">
                                    Edit
                                </a>

                                |

                                <a href="delete.php?id=<?= (int)$resource['ResourceID'] ?>">
                                    Delete
                                </a>
                            </p>

                        <?php endif; ?>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No records found.</p>

            <?php endif; ?>

        </div>

        <!-- Pagination -->

        <?php if ($totalPages > 1): ?>

            <div class="pagination">

                <?php if ($page > 1): ?>

                    <a href="?q=<?= urlencode($q) ?>&course=<?= urlencode((string)$course) ?>&page=<?= $page - 1 ?>">
                        Previous
                    </a>

                <?php endif; ?>

                <span>
                    Page <?= $page ?> of <?= $totalPages ?>
                </span>

                <?php if ($page < $totalPages): ?>

                    <a href="?q=<?= urlencode($q) ?>&course=<?= urlencode((string)$course) ?>&page=<?= $page + 1 ?>">
                        Next
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </section>

</main>

<footer>

    <p>&copy; <?= date('Y') ?> EduSpace. All rights reserved.</p>

</footer>

</body>

</html>
