<?php
require 'connect.php';
require 'auth_check.php'; 
require 'blade.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ResourceID, ResourceTitle, ThumbnailFile FROM Resources WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Resources WHERE ResourceID = :id');
        $del->execute(['id' => $id]);

        if (!empty($resource['ThumbnailFile'])) {
            $path = __DIR__ . '/uploads/' . basename($resource['ThumbnailFile']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}

echo $blade->run('delete', [
    'error'    => $error,
    'resource' => $resource,
]);

