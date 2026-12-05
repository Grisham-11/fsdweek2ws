
<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and the basics of building websites.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Computer showing web development",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Computer Science",
        "description" => "Understand computers, programming and technology.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600",
        "alt" => "Student learning on a laptop",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "Research Skills",
        "description" => "Improve your research, reading and writing skills.",
        "image" => "https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=600",
        "alt" => "Books arranged in a library",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],
    [
        "title" => "Cyber Security",
        "description" => "Learn about online safety, threats and digital security.",
        "image" => "https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600",
        "alt" => "Cyber security technology",
        "category" => [
            "Level" => "Advanced",
            "Length" => "8 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grisham's StudyHub | Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Grisham's <span>StudyHub.</span></h1>
        <p>Your Gateway to Knowledge</p>
    </header>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#beginner">Beginner Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Media</a>
        <a href="#about">About</a>
    </nav>

    <main id="home">

        <div class="content">

            <section class="welcome">
                <h2>Learn Something New Today!</h2>
                <p>
                    Welcome to Grisham's StudyHub, a platform designed
                    to help students learn new skills, explore educational
                    resources and improve their knowledge.
                </p>
                <a href="#courses" class="btn">Explore Courses</a>
            </section>

            <section id="courses">
                <h2>Popular Courses</h2>

                <div class="course-grid">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">
                            <img
                                src="<?= htmlspecialchars($course["image"]) ?>"
                                alt="<?= htmlspecialchars($course["alt"]) ?>">

                            <h3><?= htmlspecialchars($course["title"]) ?></h3>

                            <p><?= htmlspecialchars($course["description"]) ?></p>

                            <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>

                            <p><?= formatDuration((int) $course["category"]["Length"]) ?></p>
                        </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <section id="beginner">
                <h2>Beginner Courses</h2>

                <div class="course-grid">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">
                            <img
                                src="<?= htmlspecialchars($course["image"]) ?>"
                                alt="<?= htmlspecialchars($course["alt"]) ?>">

                            <h3><?= htmlspecialchars($course["title"]) ?></h3>

                            <p><?= htmlspecialchars($course["description"]) ?></p>

                            <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>

                            <p><?= formatDuration((int) $course["category"]["Length"]) ?></p>
                        </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <section>
                <h2>Course at a Glance</h2>

                <ul class="summary-list">

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?= htmlspecialchars($summary) ?></li>

                    <?php endforeach; ?>

                </ul>

                <h3 class="total-weeks">
                    Total study time: <?= $totalWeeks ?> weeks
                </h3>
            </section>

            <section id="resources">
                <h2>Study Resources</h2>

                <div class="resource-box">
                    <h3>Useful Learning Materials</h3>

                    <ul>
                        <li>Programming Notes</li>
                        <li>Computer Science Tutorials</li>
                        <li>Cyber Security Guides</li>
                        <li>Assignment Preparation</li>
                        <li>Online Research Materials</li>
                    </ul>
                </div>
            </section>

            <section id="media">
                <h2>Learning Media</h2>

                <figure>
                    <img
                        src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800"
                        alt="Student studying at a desk">

                    <figcaption>
                        A comfortable environment helps students focus.
                    </figcaption>
                </figure>

                <h3>Watch a Learning Video</h3>

                <p>
                    Learn HTML and CSS through this beginner-friendly tutorial.
                </p>

                <a href="https://www.youtube.com/watch?v=UB1O30fR-EE"
                   target="_blank" rel="noopener noreferrer">
                    Watch HTML and CSS Tutorial on YouTube
                </a>

                <h3>Listen to Learning Audio</h3>

                <audio controls>
                    <source src="https://www.w3schools.com/html/horse.mp3"
                            type="audio/mpeg">
                    Your browser does not support audio.
                </audio>

            </section>

        </div>

        <aside>
            <h2>Student Corner</h2>

            <h3>Announcements</h3>
            <p>Week 2 Workshop: Learning PHP arrays and functions.</p>

            <hr>

            <h3>Study Tips</h3>

            <ul>
                <li>Manage your time.</li>
                <li>Take regular breaks.</li>
                <li>Make short notes.</li>
                <li>Practice every day.</li>
            </ul>

            <hr>

            <h3>Useful Websites</h3>

            <ul>
                <li><a href="https://www.w3schools.com/">W3Schools</a></li>
                <li><a href="https://www.coursera.org/">Coursera</a></li>
                <li><a href="https://www.khanacademy.org/">Khan Academy</a></li>
            </ul>
        </aside>

    </main>

    <section id="about" class="about">
        <h2>About Grisham's StudyHub</h2>

        <p>
            Grisham's StudyHub is a student learning platform created
            by Grisham Chaudhary to help students access educational
            materials, improve their skills and explore new topics.
        </p>
    </section>

    <footer>
        <p>&copy; 2026 Grisham Chaudhary. All Rights Reserved.</p>
        <p>Created by Grisham | Week 2 Workshop</p>
    </footer>

</body>
</html>
