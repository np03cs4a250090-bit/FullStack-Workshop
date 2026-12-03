
<?php

require_once 'functions.php';


$courses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML and CSS.",
        "image" => "web",
        "alt" => "Web development",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],

    [
        "title" => "Programming",
        "description" => "Learn coding skills.",
        "image" => "programming",
        "alt" => "Programming",
        "category" => [
            "Level" => "Beginner",
            "Length" => 5
        ]
    ],

    [
        "title" => "Mathematics",
        "description" => "Improve your math skills.",
        "image" => "math",
        "alt" => "Mathematics",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 8
        ]
    ]
];


$beginnerCourses = getCoursesByLevel($courses, "Beginner");


$courseSummaries = getCourseSummaries($courses);


$totalWeeks = getTotalWeeks($courses);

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

        <section>
            <h2>Welcome to EduSpace!</h2>
            <p>EduSpace helps students learn new skills through courses, videos and study materials.</p>

            <figure>
                <img src="photo" alt="Books in a library">
                <figcaption>Learn something new every day!</figcaption>
            </figure>
        </section>

       
        <section id="courses">
            <h2>Popular Courses</h2>

            <div class="cards">

                <?php foreach ($courses as $course) { ?>

                    <article>
                        <img src="<?php echo $course['image']; ?>"
                             alt="<?php echo $course['alt']; ?>">

                        <h3><?php echo $course['title']; ?></h3>

                        <p><?php echo $course['description']; ?></p>

                        <p>Level: <?php echo $course['category']['Level']; ?></p>

                        <p>Duration: <?php echo formatDuration($course['category']['Length']); ?></p>
                    </article>

                <?php } ?>

            </div>
        </section>

        
        <section>
            <h2>Beginner Courses</h2>

            <div class="cards">

                <?php foreach ($beginnerCourses as $course) { ?>

                    <article>
                        <h3><?php echo $course['title']; ?></h3>
                        <p><?php echo $course['description']; ?></p>
                    </article>

                <?php } ?>

            </div>
        </section>

       
        <section>
            <h2>Course at a Glance</h2>

            <ul>
                <?php foreach ($courseSummaries as $summary) { ?>

                    <li><?php echo $summary; ?></li>

                <?php } ?>
            </ul>
        </section>

       
        <section>
            <h2>Total Study Time</h2>

            <p>Total study time: <?php echo $totalWeeks; ?> weeks</p>
        </section>

        
        <section id="resources">
            <h2>Learning Resources</h2>

            <ul>
                <li><a href="https://www.w3schools.com/html/">HTML Tutorials</a></li>
                <li><a href="https://www.w3schools.com/css/">CSS Tutorials</a></li>
                <li><a href="https://www.w3schools.com/js/">JavaScript Tutorials</a></li>
                <li><a href="https://www.khanacademy.org/">Khan Academy</a></li>
            </ul>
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

        <hr>

        <h2>Quick Links</h2>
        <a href="#courses">Courses</a><br><br>
        <a href="#resources">Resources</a><br><br>
        <a href="#media">Videos</a>
    </aside>

</main>

<footer id="contact">
    <h3>EduSpace - Student Learning Hub</h3>
    <p>Email: eduspace@example.com</p>
    <p>Copyright &copy; 2026 EduSpace</p>
</footer>

</body>
</html>
