<?php
// delete.php
session_start();
require_once __DIR__ . '/config/db.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$id     = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $delete = $pdo->prepare(
        'DELETE FROM records WHERE id = :id AND user_id = :user_id'
    );
    $delete->execute([
        'id'      => $id,
        'user_id' => $userId,
    ]);
}

header('Location: dashboard.php');
exit;