<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/validate.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseTitle, CourseDescription, CourseImage, Subject, Level, Length
     FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$currentImage = $record['CourseImage'];
$errors = [];
$c = cleanCourse([
    'title'       => $record['CourseTitle'],
    'description' => $record['CourseDescription'] ?? '',
    'subject'     => $record['Subject'],
    'level'       => $record['Level'],
    'length'      => $record['Length'],
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $c = cleanCourse($_POST);
    $errors = validateCourse($c);

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET CourseTitle = :title, CourseDescription = :description,
                     CourseImage = COALESCE(:image, CourseImage),
                     Subject = :subject, Level = :level, Length = :length
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title'       => $c['title'],
                'description' => $c['description'] === '' ? null : $c['description'],
                'image'       => $imageFile, // NULL keeps the current image
                'subject'     => $c['subject'],
                'level'       => $c['level'],
                'length'      => $c['length'],
                'id'          => $id,
            ]);
            if ($imageFile !== null && !empty($record['CourseImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['CourseImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Edit Course';
$submitLabel = 'Save changes';
require __DIR__ . '/header.php';
?>

  <main class="form-page">
    <h1>Edit Course</h1>
    <?php require __DIR__ . '/form.php'; ?>
  </main>

<?php require __DIR__ . '/footer.php'; ?>