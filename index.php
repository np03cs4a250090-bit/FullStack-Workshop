
<?php

require_once 'connect.php';
require_once 'functions.php';

// 1. Display all courses
$stmt = $pdo->prepare(
    "SELECT * FROM Course ORDER BY CourseID"
);

$stmt->execute();

$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt = $pdo->prepare(
    "SELECT * FROM Course
     WHERE Level = :level
     ORDER BY CourseID"
);

$stmt->execute([
    'level' => 'Beginner'
]);

$beginnerCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt = $pdo->prepare(
    "SELECT CourseName, Level, Length
     FROM Course
     ORDER BY CourseID"
);

$stmt->execute();

$courseSummaries = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt = $pdo->prepare(
    "SELECT SUM(Length) AS TotalWeeks
     FROM Course"
);

$stmt->execute();

$totalWeeks = $stmt->fetchColumn();


$stmt = $pdo->prepare(
    "SELECT Resource.Title, Resource.URL,
            Course.CourseName
     FROM Resource
     LEFT JOIN Course
     ON Resource.CourseID = Course.CourseID
     ORDER BY Resource.ResourceID"
);

$stmt->execute();

$resources = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    <a href="#home">Home</a>
    <a href="#courses">Courses</a>
    <a href="#resources">Resources</a>
    <a href="#media">Media</a>
    <a href="#contact">Contact</a>
</nav>


<main id="home">

    <div class="content">

        <!-- Welcome Section -->
        <section>

            <h2>Welcome to EduSpace!</h2>

            <p>
                EduSpace helps students learn new skills through
                courses, videos and study materials.
            </p>

            <figure>

                <img src="photo.jpg" alt="Books in a library">

                <figcaption>
                    Learn something new every day!
                </figcaption>

            </figure>

        </section>


        <!-- Popular Courses -->
        <section id="courses">

            <h2>Popular Courses</h2>

            <div class="cards">

                <?php if (empty($courses)): ?>

                    <p>No records found.</p>

                <?php else: ?>

                    <?php foreach ($courses as $course): ?>

                        <article>

                            <img
                                src="<?php echo htmlspecialchars($course['Image'], ENT_QUOTES, 'UTF-8'); ?>"
                                alt="<?php echo htmlspecialchars($course['CourseName'], ENT_QUOTES, 'UTF-8'); ?>"
                            >

                            <h3>
                                <?php echo htmlspecialchars($course['CourseName'], ENT_QUOTES, 'UTF-8'); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($course['Description'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                            <p>
                                Level:
                                <?php echo htmlspecialchars($course['Level'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                            <p>
                                Duration:
                                <?php echo (int)$course['Length']; ?> weeks
                            </p>

                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </section>


        <!-- Beginner Courses -->
        <section>

            <h2>Beginner Courses</h2>

            <div class="cards">

                <?php if (empty($beginnerCourses)): ?>

                    <p>No beginner courses found.</p>

                <?php else: ?>

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article>

                            <img
                                src="<?php echo htmlspecialchars($course['Image'], ENT_QUOTES, 'UTF-8'); ?>"
                                alt="<?php echo htmlspecialchars($course['CourseName'], ENT_QUOTES, 'UTF-8'); ?>"
                            >

                            <h3>
                                <?php echo htmlspecialchars($course['CourseName'], ENT_QUOTES, 'UTF-8'); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($course['Description'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                            <p>
                                Duration:
                                <?php echo (int)$course['Length']; ?> weeks
                            </p>

                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </section>


        <!-- Course at a Glance -->
        <section>

            <h2>Course at a Glance</h2>

            <ul>

                <?php foreach ($courseSummaries as $summary): ?>

                    <li>

                        <?php echo htmlspecialchars($summary['CourseName'], ENT_QUOTES, 'UTF-8'); ?>

                        -
                        <?php echo htmlspecialchars($summary['Level'], ENT_QUOTES, 'UTF-8'); ?>

                        (<?php echo (int)$summary['Length']; ?> weeks)

                    </li>

                <?php endforeach; ?>

            </ul>

        </section>


        <!-- Total Study Time -->
        <section>

            <h2>Total Study Time</h2>

            <p>
                Total study time:
                <?php echo (int)($totalWeeks ?? 0); ?> weeks
            </p>

        </section>


        <!-- Learning Resources -->
        <section id="resources">

            <h2>Learning Resources</h2>

            <?php if (empty($resources)): ?>

                <p>No records found.</p>

            <?php else: ?>

                <ul>

                    <?php foreach ($resources as $resource): ?>

                        <li>

                            <a
                                href="<?php echo htmlspecialchars($resource['URL'], ENT_QUOTES, 'UTF-8'); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >

                                <?php echo htmlspecialchars($resource['Title'], ENT_QUOTES, 'UTF-8'); ?>

                            </a>

                            (<?php echo htmlspecialchars($resource['CourseName'] ?? 'No course', ENT_QUOTES, 'UTF-8'); ?>)

                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

        </section>


        <!-- Educational Media -->
        <section id="media">

            <h2>Educational Media</h2>

            <h3>Video Tutorial</h3>

            <video width="100%" controls>

                <source src="video.mp4" type="video/mp4">

                Your browser does not support video.

            </video>


            <h3>Audio Learning</h3>

            <audio controls>

                <source src="audio.mp3" type="audio/mpeg">

                Your browser does not support audio.

            </audio>

        </section>

    </div>


    <!-- Sidebar -->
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


        <hr>


        <h2>Quick Links</h2>

        <a href="#courses">Courses</a><br><br>

        <a href="#resources">Resources</a><br><br>

        <a href="#media">Videos</a>

    </aside>

</main>


<!-- Footer -->
<footer id="contact">

    <h3>EduSpace - Student Learning Hub</h3>

    <p>Email: eduspace@example.com</p>

    <p>Copyright &copy; 2026 EduSpace</p>

</footer>

</body>

</html>
