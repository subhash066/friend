
<?php

require 'auth_check.php';
require 'connect.php';
require 'blade.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get course record
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, Image,
            AltText, LevelID, DurationWeeks
     FROM Course
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    exit('Course not found.');
}

// Get course levels
$levelStmt = $pdo->query(
    "SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID"
);
$levels = $levelStmt->fetchAll(PDO::FETCH_ASSOC);

// Existing course values
$title = $record['CourseName'];
$description = $record['Description'];
$currentImage = $record['Image'];
$alt = $record['AltText'];
$levelID = (string)$record['LevelID'];
$duration = (string)$record['DurationWeeks'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form values
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $alt = trim($_POST['alt'] ?? '');
    $levelID = $_POST['levelID'] ?? '';
    $duration = trim($_POST['duration'] ?? '');

    // Validate course title
    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Course title is required and must be within 100 characters.';
    }

    // Validate description
    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    // Validate image alt text
    if ($alt === '' || mb_strlen($alt) > 255) {
        $errors[] = 'Please enter valid image alt text.';
    }

    // Validate course level
    $validLevelIDs = array_map(
        fn($level) => (string)$level['LevelID'],
        $levels
    );

    if (!in_array((string)$levelID, $validLevelIDs, true)) {
        $errors[] = 'Please select a valid course level.';
    }

    // Validate duration
    if (
        filter_var($duration, FILTER_VALIDATE_INT) === false ||
        (int)$duration < 1
    ) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    // Validate uploaded file
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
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

    // Move new image if selected
    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $uploadDir = __DIR__ . '/uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $imagePath = $uploadDir . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // Update course
    if (!$errors) {
        try {

            // Keep current image if no new file was uploaded
            $imageValue = $imageFile !== null
                ? 'uploads/' . $imageFile
                : $currentImage;

            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET CourseName = :title,
                     Description = :description,
                     Image = :image,
                     AltText = :alt,
                     LevelID = :levelID,
                     DurationWeeks = :duration
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                ':title' => $title,
                ':description' => $description,
                ':image' => $imageValue,
                ':alt' => $alt,
                ':levelID' => $levelID,
                ':duration' => $duration,
                ':id' => $id
            ]);

            // Remove old image after new image is saved
            if (
                $imageFile !== null &&
                !empty($currentImage) &&
                strpos($currentImage, 'uploads/') === 0
            ) {
                $oldPath = __DIR__ . '/' . $currentImage;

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
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

// Display Blade view
echo $blade->run('edit', [
    'id' => $id,
    'errors' => $errors,
    'title' => $title,
    'description' => $description,
    'currentImage' => $currentImage,
    'alt' => $alt,
    'levelID' => $levelID,
    'duration' => $duration,
    'levels' => $levels
]);
