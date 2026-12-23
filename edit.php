<?php
require 'auth_check.php'; 
require 'connect.php';
require 'blade.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT ResourceID, ResourceTitle, CourseID, ThumbnailFile FROM Resources WHERE ResourceID = :id');
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) { exit('Record not found.'); }

$errors = [];
$title = $resource['ResourceTitle'];
$courseId = (int) $resource['CourseID'];
$thumbnailFile = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $courseId = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 150) { $errors[] = 'Title is required.'; }
    if ($courseId === false || $courseId < 1) {
        $errors[] = 'Please choose a valid course.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM Courses WHERE CourseID = :id');
        $check->execute(['id' => $courseId]);
        if (!$check->fetchColumn()) { $errors[] = 'Please choose an existing course.'; }
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (max 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) { $errors[] = 'Only JPG, PNG or WEBP allowed.'; $mime = null; }
        }
    }

    $uploadedPath = null;
    if (!$errors && $mime !== null) {
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null; $uploadedPath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Resources SET ResourceTitle = :title, CourseID = :course, ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile) WHERE ResourceID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'course' => $courseId,
                'thumbnail' => $thumbnailFile,
                'id' => $id,
            ]);

            if ($thumbnailFile !== null && !empty($resource['ThumbnailFile'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($resource['ThumbnailFile']);
                if (is_file($oldPath)) { unlink($oldPath); }
            }
            
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) { unlink($uploadedPath); }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved.';
        }
    }
}

$courses = $pdo->query('SELECT CourseID, CourseName FROM Courses ORDER BY CourseName')->fetchAll();

echo $blade->run('edit', [
    'errors'   => $errors,
    'title'    => $title,
    'courseId' => $courseId,
    'courses'  => $courses,
    'resource' => $resource,
]);
