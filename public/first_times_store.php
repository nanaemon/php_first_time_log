<?php
session_start();

require_once __DIR__ . '/../app/functions.php';
$pdo = require __DIR__ . '/../app/db.php';

if (empty($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

$form = $_SESSION['ft_form'] ?? null;
if (!$form) {
  // 確認画面を通ってない
  header('Location: first_times_create.php');
  exit;
}

// 1回保存したら、二重投稿防止で消す
unset($_SESSION['ft_form']);

$userId = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare(
  "INSERT INTO first_times (user_id, done_date, title, memo, feeling, genre, is_public, created_at)
   VALUES (:user_id, :done_date, :title, :memo, :feeling, :genre, :is_public, NOW())"
);

$stmt->execute([
  ':user_id' => $userId,
  ':done_date' => $form['done_date'],
  ':title' => $form['title'],
  ':memo' => $form['memo'],
  ':feeling' => (int)$form['feeling'],
  ':genre' => $form['genre'],
  ':is_public' => (int)$form['is_public'],
]);

header('Location: first_times_list.php');
exit;
