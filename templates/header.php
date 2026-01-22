<?php
// templates/header.php
require_once __DIR__ . '/../app/functions.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/svg+xml" href="../favicon.svg?v=2">
  <link rel="stylesheet" href="../css/reset.css">
  <link rel="stylesheet" href="../css/style.css">
  <title><?= isset($pageTitle) ? h($pageTitle) : 'はじめてログ' ?></title>
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="brand">はじめてログ</div>
        <div class="nav">
        <?php if (!empty($_SESSION['user_id'])): ?>
            <a href="first_times_list.php">一覧</a>
            <a href="first_times_create.php">新規登録</a>
            <a href="logout.php">ログアウト</a>
        <?php endif; ?>
        </div>
    </div>
