
<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// Search
$search = trim($_GET['q'] ?? '');

// Course filter
$courseId = filter_var(
    $_GET['course'] ?? '',
    FILTER_VALIDATE_INT
);

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

// Build SQL conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($courseId !== false && $courseId > 0) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$fromSql = ' FROM Resource r
             INNER JOIN Course c
             ON r.CourseID = c.CourseID';

// Count records
$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int)$count->fetchColumn();

$totalPages = max(1, (int)ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

// Get resources
$sql = 'SELECT r.ResourceID, r.Title, r.URL,
               c.CourseName, r.ThumbnailFile'
       . $fromSql . $whereSql
       . ' ORDER BY r.ResourceID DESC
          LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$resources = $stmt->fetchAll();

// Get courses for filter
$courses = $pdo->query(
    'SELECT CourseID, CourseName
     FROM Course
     ORDER BY CourseName'
)->fetchAll();

?>


<!DOCTYPE html>
<html>
<head>
    <title>EduSpace</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>EduSpace</h1>
    <p>Your Gateway to Knowledge</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="#resources">Resources</a>
    <a href="add.php">Add Resource</a>
    <a href="#contact">Contact</a>
</nav>

<main id="home">

    <div class="content">

        <section>
            <h2>Welcome to EduSpace!</h2>

            <p>
                EduSpace helps students learn new skills through
                courses, videos and study materials.
            </p>

            <figure>
                <img src="photo.jpg" alt="Books in a library">
                <figcaption>Learn something new every day!</figcaption>
            </figure>
        </section>

        <!-- Search and Filter -->
        <section id="resources">

            <h2>Learning Resources</h2>

            <form method="get" action="index.php" class="search-form">

                <input
                    type="search"
                    name="q"
                    placeholder="Search resources"
                    value="<?php echo htmlspecialchars($search); ?>"
                >

                <select name="course">

                    <option value="">All courses</option>

                    <?php foreach ($courses as $c): ?>

                        <option
                            value="<?php echo (int)$c['CourseID']; ?>"
                            <?php echo (string)$c['CourseID'] === (string)$courseId ? 'selected' : ''; ?>
                        >
                            <?php echo htmlspecialchars($c['CourseName']); ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <button type="submit">Search</button>

                <a href="index.php">Reset</a>

            </form>

            <!-- Resource Cards -->
            <section class="resource-grid">

                <?php if (!$resources): ?>

                    <p>No records found.</p>

                <?php endif; ?>

                <?php foreach ($resources as $row): ?>

                    <article class="card">

                        <?php if (!empty($row['ThumbnailFile'])): ?>

                            <img
                                src="uploads/<?php echo rawurlencode($row['ThumbnailFile']); ?>"
                                alt="<?php echo htmlspecialchars($row['Title']); ?>"
                            >

                        <?php else: ?>

                           <img src="photo.jpg" alt="No image available">

                        <?php endif; ?>

                        <h3>
                            <?php echo htmlspecialchars($row['Title']); ?>
                        </h3>

                        <p>
                            Course:
                            <?php echo htmlspecialchars($row['CourseName']); ?>
                        </p>

                        <p>
                            <a href="<?php echo htmlspecialchars($row['URL'], ENT_QUOTES, 'UTF-8'); ?>"
                               target="_blank"
                               rel="noopener noreferrer">
                                Open Resource
                            </a>
                        </p>

                        <a href="edit.php?id=<?php echo (int)$row['ResourceID']; ?>">
                            Edit
                        </a>

                        |

                        <a href="delete.php?id=<?php echo (int)$row['ResourceID']; ?>">
                            Delete
                        </a>

                    </article>

                <?php endforeach; ?>

            </section>

            <!-- Pagination -->
            <div class="pagination">

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <?php

                    $linkParams = ['page' => $i];

                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }

                    if ($courseId !== false && $courseId > 0) {
                        $linkParams['course'] = $courseId;
                    }

                    $url = 'index.php?' . http_build_query($linkParams);

                    ?>

                    <a
                        href="<?php echo htmlspecialchars($url); ?>"
                        class="<?php echo $i === $page ? 'active' : ''; ?>"
                    >
                        <?php echo $i; ?>
                    </a>

                <?php endfor; ?>

            </div>

        </section>

        <section id="media">

            <h2>Educational Media</h2>

            <h3>Video Tutorial</h3>

            <video width="100%" controls>
                <source src="video.mp4" type="video/mp4">
            </video>

            <h3>Audio Learning</h3>

            <audio controls>
                <source src="audio.mp3" type="audio/mpeg">
            </audio>

        </section>

    </div>

    <aside>

        <h2>Study Tips</h2>

        <ul>
            <li>Study daily.</li>
            <li>Take short breaks.</li>
            <li>Practice regularly.</li>
            <li>Make notes.</li>
            <li>Revise lessons.</li>
        </ul>

        <hr>

        <h2>Announcements</h2>

        <p>New study materials are available!</p>

    </aside>

</main>

<footer id="contact">

    <h3>EduSpace - Student Learning Hub</h3>

    <p>Email: eduspace@example.com</p>

    <p>Copyright &copy; 2026 EduSpace</p>

</footer>

</body>
</html>
