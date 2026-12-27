<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/validate.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'm.CourseTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '' && in_array($filter, LEVELS, true)) {
    $where[] = 'm.Level = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.CourseTitle, m.CourseDescription, m.CourseImage, m.Subject, m.Level, m.Length'
     . $fromSql . $whereSql
     . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

// Beginner section (not affected by search or page)
$beginnerStmt = $pdo->prepare(
  'SELECT CourseID, CourseTitle, CourseDescription, CourseImage, Level, Length
   FROM Course WHERE Level = :level ORDER BY CourseID DESC'
);
$beginnerStmt->execute(['level' => 'Beginner']);
$beginnerCourses = $beginnerStmt->fetchAll();

// Sidebar list (all courses)
$allStmt = $pdo->prepare('SELECT CourseTitle, Length FROM Course ORDER BY CourseID DESC');
$allStmt->execute();
$allCourses = $allStmt->fetchAll();

$pageTitle = 'StudyShelf';
require __DIR__ . '/header.php';
?>

  <main>

    <div class="content">

      <section class="hero">
        <img src="uploads/all.jpg" alt="Abstract shapes in lavender and grey">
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

        <form method="get" action="index.php" class="search-form">
          <input type="search" name="q" placeholder="Search courses" value="<?= htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All levels</option>
            <?php foreach (LEVELS as $lvl): ?>
              <option value="<?= htmlspecialchars($lvl) ?>"<?= $filter === $lvl ? ' selected' : '' ?>>
                <?= htmlspecialchars($lvl) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <div class="gallery">

          <?php if (!$courses): ?>
            <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($courses as $index => $course): ?>
          <article class="card<?= ($offset + $index) === 0 ? ' feature' : '' ?>">
            <?php if (!empty($course['CourseImage'])): ?>
              <img src="uploads/<?= rawurlencode($course['CourseImage']) ?>" alt="">
            <?php endif; ?>
            <div class="card-body">
              <p class="card-meta"><span><?= sprintf('%02d', $offset + $index + 1) ?></span><?= htmlspecialchars($course['Subject']) ?></p>
              <h3><?= htmlspecialchars($course['CourseTitle']) ?></h3>
              <p><?= htmlspecialchars($course['CourseDescription'] ?? '') ?></p>
              <div class="card-actions">
                <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
              </div>
            </div>
          </article>
          <?php endforeach; ?>

        </div>

        <div class="pagination">
          <?php for ($i = 1; $i <= $totalPages; $i++):
              $linkParams = ['page' => $i];
              if ($search !== '') { $linkParams['q'] = $search; }
              if ($filter !== '') { $linkParams['filter'] = $filter; }
              $url = 'index.php?' . http_build_query($linkParams);
          ?>
            <a href="<?= htmlspecialchars($url) ?>"<?= $i === $page ? ' class="current"' : '' ?>><?= $i ?></a>
          <?php endfor; ?>
        </div>
      </section>

      <section class="gallery-section" id="beginner">
        <h2>Beginner courses</h2>
        <div class="gallery">

          <?php if (!$beginnerCourses): ?>
            <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <?php if (!empty($course['CourseImage'])): ?>
              <img src="uploads/<?= rawurlencode($course['CourseImage']) ?>" alt="">
            <?php endif; ?>
            <div class="card-body">
              <p class="card-meta"><?= htmlspecialchars($course['Level']) ?> / <?= htmlspecialchars($course['Length']) ?></p>
              <h3><?= htmlspecialchars($course['CourseTitle']) ?></h3>
              <p><?= htmlspecialchars($course['CourseDescription'] ?? '') ?></p>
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
        <img src="uploads/img.jpg" alt="Abstract portrait mark">
        <figcaption>Study group, college library.</figcaption>
      </figure>

      <p>Small memo where i put the notes and tutorials of my studies.</p>

      <h3>Course at a glance</h3>
      <ul>
        <?php foreach ($allCourses as $course): ?>
          <li><?= htmlspecialchars($course['CourseTitle']) ?> (<?= htmlspecialchars($course['Length']) ?>)</li>
        <?php endforeach; ?>
      </ul>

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

<?php require __DIR__ . '/footer.php'; ?>