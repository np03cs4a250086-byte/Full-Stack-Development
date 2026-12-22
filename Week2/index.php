<?php
  function getCoursesByLevel($courses, $level) {
    return array_filter($courses, fn($course) => $course["category"]["Level"] == $level);
  }

  $featuredCourses = [
    [
      "title" => "HTML and CSS from zero",
      "description" => "Eight lessons on semantic tags, Flexbox, Grid and media queries. Each one ends with a small exercise.",
      "image" => "htss.png",
      "alt" => "Abstract circle and block shapes",
      "category" => ["Subject" => "Web dev", "Level" => "Beginner", "Length" => "8 weeks"]
    ],
    [
      "title" => "Numerical methods",
      "description" => "Bisection, Newton-Raphson and friends.",
      "image" => "math.jpg",
      "alt" => "Abstract block and circle shapes",
      "category" => ["Subject" => "Maths", "Level" => "Intermediate", "Length" => "5 weeks"]
    ],
    [
      "title" => "Python basics",
      "description" => "Loops, functions and reading files.",
      "image" => "pyt.jpg",
      "alt" => "Abstract tall bar and circle shapes",
      "category" => ["Subject" => "Python", "Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
      "title" => "Essay writing",
      "description" => "Structure that markers actually like.",
      "image" => "ess.jpg",
      "alt" => "Abstract circle and rectangle shapes",
      "category" => ["Subject" => "Writing", "Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
      "title" => "Exam week plan",
      "description" => "A planner you can print and stick on the wall.",
      "image" => "exa.png",
      "alt" => "Abstract rectangle shapes",
      "category" => ["Subject" => "Study", "Level" => "Intermediate", "Length" => "1 week"]
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyShelf</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <nav>

      <a href="#" class="logo">Study <span>Shelf</span></a>

      <ul class="nav-links">
        <li><a href="#courses">Courses</a></li>
        <li><a href="#watch">Watch</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>

    <div class="content">

      <section class="hero">
        <img src="all.jpg" alt="Abstract shapes in lavender and grey">
        <div class="hero-text">
          <p class="eyebrow">Free notes / Kathmandu</p>
          <h1>Learn it once, properly</h1>
          <p>Notes, video lessons and tutorials for students, written by a
             student who got tired of searching for decent ones.</p>
          <a href="#courses" class="button">Browse courses</a>
        </div>
      </section>

      <section class="gallery-section" id="courses">
        <h2>Courses</h2>

        <div class="gallery">

          <?php foreach ($featuredCourses as $index => $course): ?>
          <article class="card<?= $index === 0 ? ' feature' : '' ?>">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <p class="card-meta"><span>0<?= $index + 1 ?></span><?= $course["category"]["Subject"] ?></p>
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <a href="#" class="card-link">Read more</a>
            </div>
          </article>
          <?php endforeach; ?>

        </div>
      </section>

      <section class="gallery-section" id="beginner">
        <h2>Beginner courses</h2>

        <div class="gallery">

          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <p class="card-meta"><?= $course["category"]["Level"] ?> / <?= $course["category"]["Length"] ?></p>
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <a href="#" class="card-link">Read more</a>
            </div>
          </article>
          <?php endforeach; ?>

        </div>
      </section>

      <section class="gallery-section" id="watch">
        <h2>Watch and listen</h2>

        <div class="media-grid">

          <figure>
            <video controls>
              <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
              Your browser does not support video.
            </video>
            <figcaption>Video: how Flexbox works.</figcaption>
          </figure>

          <figure>
            <audio controls>
              <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3" type="audio/mpeg">
              Your browser does not support audio.
            </audio>
            <figcaption>Audio: study tips, ep. 3.</figcaption>
          </figure>

        </div>
      </section>

    </div>

    <aside id="about">
      <h2>About</h2>

      <figure>
        <img src="img.jpg" alt="Abstract portrait mark">
        <figcaption>Study group, college library.</figcaption>
      </figure>

      <p>Small memo where i put the notes and tutorials of my studies.</p>

      <h3>Course at a glance</h3>
      <ul>
        <li>HTML and CSS from zero (8 weeks)</li>
        <li>Numerical methods (5 weeks)</li>
        <li>Python basics (6 weeks)</li>
        <li>Essay writing (4 weeks)</li>
        <li>Exam week plan (1 week)</li>
      </ul>
      <p>Total study time: 24 weeks</p>

      <h3>News</h3>
      <dl class="meta-list">
        <dt>This week</dt>
        <dd>Viva notes added</dd>
        <dt>New video</dt>
        <dd>Intro to Flexbox</dd>
        <dt>Coming soon</dt>
        <dd>Exam week tips</dd>
      </dl>
    </aside>

  </main>

  <footer id="contact">
    <p>StudyShelf, Kathmandu</p>
    <p class="footer-mail"><a href="#">kan@studyshelf.ye</a></p>
    <small>Made By Safal Karki</small>
  </footer>

</body>
</html>