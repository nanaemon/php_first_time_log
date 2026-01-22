<?php
session_start();

require_once __DIR__ . '/../app/functions.php';

// ★ここが重要：db.php の戻り値(PDO)を $pdo に入れる
$pdo = require __DIR__ . '/../app/db.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
  $_SESSION['login_error'] = '入力が不足しています。';
  header('Location: login.php');
  exit;
}

$stmt = $pdo->prepare('SELECT id, password_hash, role FROM users WHERE email = :email LIMIT 1');
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
  $_SESSION['login_error'] = 'メールアドレスまたはパスワードが違います。';
  header('Location: login.php');
  exit;
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['role'] = (string)$user['role'];

header('Location: first_times_list.php');
exit;
