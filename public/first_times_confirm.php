<?php
session_start();
require_once __DIR__ . '/../app/functions.php';

if (empty($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

$done_date = trim($_POST['done_date'] ?? '');
$title = trim($_POST['title'] ?? '');
$memo = trim($_POST['memo'] ?? '');
$feeling = (int)($_POST['feeling'] ?? 0);
$genre = trim($_POST['genre'] ?? '');
$is_public = (int)($_POST['is_public'] ?? 0);

$genres = ['日常','仕事・学び','こころ','表現・趣味'];
$errors = [];

// バリデーション（最低限）
if ($done_date === '') $errors[] = '日付を入力してね。';
if ($title === '') $errors[] = '「はじめてのこと」を入力してね。';
if ($feeling < 1 || $feeling > 5) $errors[] = '気持ちは1〜5で選んでね。';
if (!in_array($genre, $genres, true)) $errors[] = 'ジャンルを選んでね。';
if (!in_array($is_public, [0,1], true)) $errors[] = '公開設定が不正です。';

// エラーなら入力画面へ戻す
if ($errors) {
  $_SESSION['ft_errors'] = $errors;
  $_SESSION['ft_form'] = [
    'done_date' => $done_date ?: date('Y-m-d'),
    'title' => $title,
    'memo' => $memo,
    'feeling' => ($feeling >= 1 && $feeling <= 5) ? $feeling : 3,
    'genre' => in_array($genre, $genres, true) ? $genre : '日常',
    'is_public' => $is_public,
  ];
  header('Location: first_times_create.php');
  exit;
}

// 確認OKならセッションに保存（storeで使う）
$_SESSION['ft_form'] = [
  'done_date' => $done_date,
  'title' => $title,
  'memo' => $memo,
  'feeling' => $feeling,
  'genre' => $genre,
  'is_public' => $is_public,
];

function stars(int $n): string {
  return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
}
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
  <title>確認</title>
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="brand">はじめてログ</div>
      <div class="nav">
        <a href="first_times_list.php">一覧</a>
        <a href="logout.php">ログアウト</a>
      </div>
    </div>

    <div class="card">
      <div class="h1" style="margin-bottom:6px;">これは、あなたの「はじめて」です。</div>
      <p class="help" style="margin:0 0 14px 0;">この内容で保存していい？</p>

      <div class="card" style="box-shadow:none; margin-top:10px;">
        <table class="table">
          <tbody>
            <tr>
              <th style="width:160px; color:var(--muted); font-weight:600;">やった日</th>
              <td><?= h($done_date) ?></td>
            </tr>
            <tr>
              <th style="color:var(--muted); font-weight:600;">はじめてのこと</th>
              <td style="font-weight:700;"><?= h($title) ?></td>
            </tr>
            <tr>
              <th style="color:var(--muted); font-weight:600;">気持ち</th>
              <td><?= h(stars($feeling)) ?></td>
            </tr>
            <tr>
              <th style="color:var(--muted); font-weight:600;">ジャンル</th>
              <td><span class="badge"><?= h($genre) ?></span></td>
            </tr>
            <tr>
              <th style="color:var(--muted); font-weight:600;">公開</th>
              <td><?= $is_public ? '公開' : '非公開' ?></td>
            </tr>
            <tr>
              <th style="color:var(--muted); font-weight:600;">ひとこと感想</th>
              <td><?= $memo === '' ? '<span style="color:var(--muted);">（未入力）</span>' : nl2br(h($memo)) ?></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div style="display:flex; gap:10px; margin-top:16px; flex-wrap:wrap;">
        <form method="post" action="first_times_store.php" style="margin:0;">
          <button class="btn" type="submit">この記録を残す</button>
        </form>

        <a class="btn btn-sub" href="first_times_create.php">内容を修正する</a>
        <a class="btn btn-sub" href="first_times_list.php">一覧に戻る</a>
      </div>
    </div>

    <div class="footer">© <?= date('Y') ?> はじめてログ</div>
  </div>
</body>
</html>
