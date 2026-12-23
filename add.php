<?php
require 'auth_check.php'; 
require 'connect.php';
require 'blade.php';

$errors = [];
$title = '';
$courseId = false;
$thumbnailFile = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $courseId = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must fit the title column.';
    }

    if ($courseId === false || $courseId < 1) {
        $errors[] = 'Please choose a valid course.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM Courses WHERE CourseID = :id');
        $check->execute(['id' => $courseId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing course.';
        }
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $mime = null;
    $file = $_FILES['file'] ?? null;
    $uploadedPath = null;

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
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Resources (ResourceTitle, Description, CourseID, ResourceType, ThumbnailFile)
                 VALUES (:title, :description, :course, :type, :thumbnail)'
            );
            $stmt->execute([
                'title' => $title,
                'description' => 'Added from the website',
                'course' => $courseId,
                'type' => 'Study Notes',
                'thumbnail' => $thumbnailFile,
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$courses = $pdo->query('SELECT CourseID, CourseName FROM Courses ORDER BY CourseName')->fetchAll();

echo $blade->run('add', [
    'errors'   => $errors,
    'title'    => $title,
    'courseId' => $courseId,
    'courses'  => $courses,
]);

