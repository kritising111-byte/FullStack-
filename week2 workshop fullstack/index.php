
<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/functions.php';

$featuredCourses = [
    [
        "title" => "HTML Fundamentals",
        "description" => "Learn the structure of web pages using headings, paragraphs, links and HTML.",
        "image" => "images/html.svg",
        "alt" => "HTML fundamentals illustration",
        "category" => ["Level" => "Beginner", "Length" => 4]
    ],
    [
        "title" => "CSS Styling",
        "description" => "Create attractive layouts using colors, Flexbox, Grid and responsive design.",
        "image" => "images/css.svg",
        "alt" => "CSS styling illustration",
        "category" => ["Level" => "Beginner", "Length" => 3]
    ],
    [
        "title" => "JavaScript Basics",
        "description" => "Understand variables, functions, events and interactive websites.",
        "image" => "images/javascript.svg",
        "alt" => "JavaScript illustration",
        "category" => ["Level" => "Intermediate", "Length" => 5]
    ],
    [
        "title" => "PHP Development",
        "description" => "Learn server-side programming, PHP syntax, arrays and functions.",
        "image" => "images/php.svg",
        "alt" => "PHP illustration",
        "category" => ["Level" => "Intermediate", "Length" => 4]
    ],
    [
        "title" => "Database Management",
        "description" => "Learn tables, SQL queries and storing information.",
        "image" => "images/database.svg",
        "alt" => "Database illustration",
        "category" => ["Level" => "Beginner", "Length" => 3]
    ]
];

$announcements = [
    "New HTML learning resources are available.",
    "Practice responsive layouts with CSS.",
    "Explore the latest study materials."
];

$studyTips = [
    "Set a small learning goal every day.",
    "Practise instead of only reading.",
    "Take short breaks and review your notes.",
    "Build small projects to improve your skills."
];

$learningResources = [
    [
        "name" => "W3Schools",
        "description" => "Beginner-friendly web development tutorials.",
        "url" => "https://www.w3schools.com/"
    ],
    [
        "name" => "MDN Web Docs",
        "description" => "Documentation for web technologies.",
        "url" => "https://developer.mozilla.org/"
    ],
    [
        "name" => "PHP Manual",
        "description" => "Official PHP documentation.",
        "url" => "https://www.php.net/manual/en/"
    ],
    [
        "name" => "Khan Academy",
        "description" => "Free lessons for different subjects.",
        "url" => "https://www.khanacademy.org/"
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

    <title>Padhailekhai | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>


<header class="site-header" id="home">

    <div class="header-inner">

        <a class="brand" href="#home">
            <span class="brand-mark"></span>
            <span>padhailekhai</span>
        </a>

        <p class="header-tagline">
            Your gateway to knowledge and learning
        </p>

        <a class="header-cta" href="#courses">
            Explore courses ↗
        </a>

    </div>

</header>

<nav class="main-nav">

    <div class="nav-inner">

        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#beginner-courses">Beginner</a>
        <a href="#course-overview">Overview</a>
        <a href="#tutorials">Tutorials</a>
        <a href="#gallery">Gallery</a>
        <a href="#media">Media</a>
        <a href="#resources">Resources</a>
        <a href="#contact">Contact</a>

    </div>

</nav>

<main>

<section class="hero page-width">

    <div class="hero-copy">

        <span class="eyebrow">
            LEARN • PRACTISE • GROW
        </span>

        <h1>
            Make learning a part of your
            <span>everyday life.</span>
        </h1>

        <p>
            Explore useful courses, improve your digital skills
            and learn at your own pace with padhailekhai.
        </p>

        <div class="hero-actions">

            <a class="button button-primary" href="#courses">
                Explore courses
            </a>

            <a class="text-link" href="#tutorials">
                Start learning →
            </a>

        </div>

        <div class="hero-note">
            <span class="note-icon">✓</span>
            <span>Simple resources for curious learners</span>
        </div>

    </div>

    <div class="hero-visual">

        <img src="images/hero-learning.svg"
             alt="Student learning with a computer">

        <div class="floating-note">
            <strong>Keep learning</strong>
            <span>One step at a time.</span>
        </div>

    </div>

</section>

<section class="intro-strip page-width">

    <div>
        <span class="strip-icon"></span>
        <span>
            <strong>Useful courses</strong>
            <small>Learn practical skills</small>
        </span>
    </div>

    <div>
        <span class="strip-icon"></span>
        <span>
            <strong>Study resources</strong>
            <small>Explore helpful materials</small>
        </span>
    </div>

    <div>
        <span class="strip-icon"></span>
        <span>
            <strong>Audio & video</strong>
            <small>Learn in different ways</small>
        </span>
    </div>

</section>

<div class="content-layout page-width">

<div class="main-content">


<section class="content-section" id="courses">

    <div class="section-heading">

        <div>
            <span class="eyebrow">BUILD YOUR SKILLS</span>
            <h2>Explore popular courses</h2>
        </div>

        <span class="section-count">
            <?php echo count($featuredCourses); ?> courses
        </span>

    </div>

    <p class="section-intro">
        Choose a topic and start building your knowledge.
    </p>

    <div class="course-grid">

        <?php foreach ($featuredCourses as $course): ?>

        <article class="course-card">

            <img class="course-image"
                 src="<?php echo htmlspecialchars($course['image']); ?>"
                 alt="<?php echo htmlspecialchars($course['alt']); ?>">

            <div class="course-body">

                <div class="course-topline">

                    <span class="level-tag">
                        <?php echo htmlspecialchars($course['category']['Level']); ?>
                    </span>

                    <span class="duration">
                        <?php echo formatDuration((int)$course['category']['Length']); ?>
                    </span>

                </div>

                <h3>
                    <?php echo htmlspecialchars($course['title']); ?>
                </h3>

                <p>
                    <?php echo htmlspecialchars($course['description']); ?>
                </p>

                <a class="card-link" href="#tutorials">
                    Explore topic →
                </a>

            </div>

        </article>

        <?php endforeach; ?>

    </div>

</section>


<section class="content-section soft-section"
         id="beginner-courses">

    <div class="section-heading">
        <div>
            <span class="eyebrow">START HERE</span>
            <h2>Beginner-friendly courses</h2>
        </div>
    </div>

    <p class="section-intro">
        These courses are a good place to begin.
    </p>

    <div class="beginner-grid">

        <?php foreach ($beginnerCourses as $course): ?>

        <article class="beginner-item">

            <span class="beginner-check">✓</span>

            <div>

                <h3>
                    <?php echo htmlspecialchars($course['title']); ?>
                </h3>

                <p>
                    <?php echo htmlspecialchars($course['description']); ?>
                </p>

                <small>
                    <?php echo formatDuration((int)$course['category']['Length']); ?>
                    learning plan
                </small>

            </div>

        </article>

        <?php endforeach; ?>

    </div>

</section>


<section class="content-section" id="course-overview">

    <div class="section-heading">
        <div>
            <span class="eyebrow">YOUR LEARNING PLAN</span>
            <h2>Courses at a glance</h2>
        </div>
    </div>

    <ul class="summary-list">

        <?php foreach ($courseSummaries as $summary): ?>

        <li>
            <span class="summary-dot"></span>
            <?php echo htmlspecialchars($summary); ?>
        </li>

        <?php endforeach; ?>

    </ul>

    <div class="total-weeks">

        <span class="total-number">
            <?php echo $totalWeeks; ?>
        </span>

        <span>
            <strong>Total study time</strong>
            <small>Combined learning time in weeks</small>
        </span>

    </div>

</section>

<section class="content-section" id="tutorials">

    <div class="section-heading">
        <div>
            <span class="eyebrow">KEEP PRACTISING</span>
            <h2>Latest tutorials</h2>
        </div>
    </div>

    <div class="tutorial-list">

        <article class="tutorial-item">
            <span class="tutorial-number">01</span>
            <div>
                <h3>HTML Fundamentals</h3>
                <p>Learn HTML tags, headings, paragraphs and links.</p>
            </div>
            <span class="tutorial-arrow">↗</span>
        </article>

        <article class="tutorial-item">
            <span class="tutorial-number">02</span>
            <div>
                <h3>CSS Fundamentals</h3>
                <p>Learn colors, backgrounds, Flexbox and CSS Grid.</p>
            </div>
            <span class="tutorial-arrow">↗</span>
        </article>

        <article class="tutorial-item">
            <span class="tutorial-number">03</span>
            <div>
                <h3>JavaScript Basics</h3>
                <p>Learn variables, functions and events.</p>
            </div>
            <span class="tutorial-arrow">↗</span>
        </article>

    </div>

</section>

<section class="content-section" id="gallery">

    <div class="section-heading">
        <div>
            <span class="eyebrow">A LITTLE INSPIRATION</span>
            <h2>Learning gallery</h2>
        </div>
    </div>

    <p class="section-intro">
        Different ways to stay curious and focused.
    </p>

    <div class="gallery-grid">

        <figure>
            <img src="images/hero-learning.svg"
                 alt="Digital learning">
            <figcaption>Digital learning</figcaption>
        </figure>

        <figure>
            <img src="images/study.svg"
                 alt="Study materials">
            <figcaption>Study materials</figcaption>
        </figure>

        <figure>
            <img src="images/community.svg"
                 alt="Students learning together">
            <figcaption>Learning together</figcaption>
        </figure>

    </div>

</section>


<section class="content-section" id="media">

    <div class="section-heading">
        <div>
            <span class="eyebrow">LEARN YOUR WAY</span>
            <h2>Educational multimedia</h2>
        </div>
    </div>

    <div class="media-card">

        <div class="media-heading">
            <span class="media-icon"></span>
            <div>
                <h3>Educational video</h3>
                <p>Watch and learn.</p>
            </div>
        </div>

        <video controls preload="metadata"
               poster="images/hero-learning.svg">

            <source src="7437709-uhd_4096_1974_30fps.mp4"
                    type="video/mp4">

            Your browser does not support HTML5 video.

        </video>

    </div>

    <div class="media-card audio-card">

        <div class="media-heading">
            <span class="media-icon"></span>
            <div>
                <h3>Audio learning</h3>
                <p>Listen while studying.</p>
            </div>
        </div>

        <audio controls preload="metadata">

            <source src="the_mountain-study-music-602501.mp3"
                    type="audio/mpeg">

            Your browser does not support HTML5 audio.

        </audio>

    </div>

</section>


<section class="content-section" id="resources">

    <div class="section-heading">
        <div>
            <span class="eyebrow">USEFUL LINKS</span>
            <h2>Learning resources</h2>
        </div>
    </div>

    <div class="resource-grid">

        <?php foreach ($learningResources as $resource): ?>

        <article class="resource-card">

            <span class="resource-symbol">↗</span>

            <h3>
                <?php echo htmlspecialchars($resource['name']); ?>
            </h3>

            <p>
                <?php echo htmlspecialchars($resource['description']); ?>
            </p>

            <a href="<?php echo htmlspecialchars($resource['url']); ?>"
               target="_blank" rel="noopener noreferrer">
                Visit resource →
            </a>

        </article>

        <?php endforeach; ?>

    </div>

</section>

</div>


<aside class="sidebar">

    <div class="sidebar-card">

        <span class="eyebrow">STAY UPDATED</span>

        <h2>Quick information</h2>

        <h3>Latest announcements</h3>

        <ul class="sidebar-list">

            <?php foreach ($announcements as $announcement): ?>

            <li>
                <?php echo htmlspecialchars($announcement); ?>
            </li>

            <?php endforeach; ?>

        </ul>

        <div class="sidebar-divider"></div>

        <h3>Study tips</h3>

        <ul class="sidebar-list">

            <?php foreach ($studyTips as $tip): ?>

            <li>
                <?php echo htmlspecialchars($tip); ?>
            </li>

            <?php endforeach; ?>

        </ul>

        <div class="sidebar-divider"></div>

        <h3>Popular topics</h3>

        <div class="topic-tags">
            <span>HTML & CSS</span>
            <span>Programming</span>
            <span>Databases</span>
            <span>Digital skills</span>
        </div>

    </div>

    <div class="sidebar-quote">

        <span>“</span>

        <p>Learning never exhausts the mind.</p>

        <small>Keep exploring. Keep growing.</small>

    </div>

</aside>

</div>

</main>


<footer id="contact">

    <div class="footer-inner page-width">

        <div class="footer-about">

            <a class="brand footer-brand" href="#home">
                <span class="brand-mark"></span>
                <span>padhailekhai</span>
            </a>

            <p>
                A student learning platform dedicated to making
                knowledge and useful study resources easier to explore.
            </p>

        </div>

        <div>
            <h3>Explore</h3>
            <a href="#courses">Courses</a>
            <a href="#tutorials">Tutorials</a>
            <a href="#resources">Resources</a>
        </div>

        <div>
            <h3>Get in touch</h3>
            <p>Email: info@padhailekhai.com</p>
            <p>Learn Today, Lead Tomorrow!</p>
        </div>

    </div>

    <div class="copyright">
        © <?php echo date('Y'); ?> padhailekhai. All rights reserved.
    </div>

</footer>

</body>
</html>
