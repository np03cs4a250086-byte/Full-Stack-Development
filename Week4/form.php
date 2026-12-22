<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="course-form">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" value="<?= htmlspecialchars($c['title']) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="5"><?= htmlspecialchars($c['description']) ?></textarea>

  <label for="subject">Subject</label>
  <input type="text" id="subject" name="subject" value="<?= htmlspecialchars($c['subject']) ?>">

  <label for="level">Level</label>
  <select id="level" name="level">
    <option value="">Choose a level</option>
    <?php foreach (LEVELS as $lvl): ?>
      <option value="<?= htmlspecialchars($lvl) ?>"<?= $c['level'] === $lvl ? ' selected' : '' ?>>
        <?= htmlspecialchars($lvl) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="length">Length</label>
  <input type="text" id="length" name="length" placeholder="8 weeks" value="<?= htmlspecialchars($c['length']) ?>">

  <?php if (!empty($currentImage)): ?>
    <p>Current image:</p>
    <img class="thumb" src="uploads/<?= rawurlencode($currentImage) ?>" alt="">
  <?php endif; ?>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

  <button type="submit"><?= htmlspecialchars($submitLabel) ?></button>
  <a href="index.php">Cancel</a>
</form>