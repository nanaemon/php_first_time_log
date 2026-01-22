<?php
session_start();

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);

// すでにログイン済みなら一覧へ
if (!empty($_SESSION['user_id'])) {
  header('Location: first_times_list.php');
  exit;
}
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/svg+xml" href="../favicon.svg?v=2">
  <title>ログイン | はじめてログ</title>
  <link rel="stylesheet" href="../css/auth.css">
</head>
<body>
  <div class="shell">
    <div class="brand">はじめてログ</div>
    <p class="tag">これは、あなたの「はじめて」を残す場所。</p>

    <div class="card">
      <div class="h1">ログイン</div>
      <p class="help">メールアドレスとパスワードを入力してください。</p>

      <?php if ($error): ?>
        <div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <form method="post" action="login_post.php">
        <label class="label">メールアドレス</label>
        <input type="email" name="email" required>

        <label class="label">パスワード</label>
        <input type="password" name="password" required>

        <button class="btn" type="submit">ログインする</button>
      </form>
    </div>

    <div class="footer">© <?= date('Y') ?> はじめてログ</div>
  </div>
</body>
</html>
