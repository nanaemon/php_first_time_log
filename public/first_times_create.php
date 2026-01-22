<?php
session_start();
require_once __DIR__ . '/../app/functions.php';

if (empty($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

// 初期値
$old = $_SESSION['ft_form'] ?? [
  'done_date' => date('Y-m-d'),
  'title' => '',
  'memo' => '',
  'feeling' => 3,
  'genre' => '日常',
  'is_public' => 0,
];
unset($_SESSION['ft_form']);

$errors = $_SESSION['ft_errors'] ?? [];
unset($_SESSION['ft_errors']);

$genres = ['日常','仕事・学び','こころ','表現・趣味'];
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
  <title>登録</title>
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
      <div class="h1">はじめてを登録</div>
      <p class="help">どんなに小さくても大丈夫。今日の「はじめて」を残そう。</p>

      <?php if ($errors): ?>
        <div class="alert">
          <ul style="margin:0; padding-left:18px;">
            <?php foreach ($errors as $e): ?>
              <li><?= h($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" action="first_times_confirm.php">
        <div class="form-row">
          <label class="label">やった日</label>
          <input type="date" name="done_date" value="<?= h($old['done_date']) ?>" required>
        </div>

        <div class="form-row">
          <label class="label">はじめてのこと（短文）</label>
          <input type="text" name="title" value="<?= h($old['title']) ?>" maxlength="255" required placeholder="例：一人で映画館に行った">
        </div>

        <div class="form-row">
          <label class="label">ひとこと感想</label>
          <textarea name="memo" rows="4" placeholder="思ったこと、感じたことを少しだけ。"><?= h($old['memo']) ?></textarea>
        </div>

        <div class="form-row">
          <label class="label">気持ち（★1〜5）</label>
          <select name="feeling" required>
            <?php for ($i=1; $i<=5; $i++): ?>
              <option value="<?= $i ?>" <?= ((int)$old['feeling'] === $i) ? 'selected' : '' ?>>
                <?= $i ?>
              </option>
            <?php endfor; ?>
          </select>
        </div>

        <div class="form-row">
          <label class="label">ジャンル</label>
          <div class="radio-row">
            <?php foreach ($genres as $g): ?>
              <label class="pill">
                <input type="radio" name="genre" value="<?= h($g) ?>" <?= ($old['genre'] === $g) ? 'checked' : '' ?> required>
                <?= h($g) ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="form-row">
          <label class="label">公開設定</label>
          <div class="radio-row">
            <label class="pill">
              <input type="radio" name="is_public" value="0" <?= ((int)$old['is_public'] === 0) ? 'checked' : '' ?>>
              非公開
            </label>
            <label class="pill">
              <input type="radio" name="is_public" value="1" <?= ((int)$old['is_public'] === 1) ? 'checked' : '' ?>>
              公開
            </label>
          </div>
        </div>

        <div style="display:flex; gap:10px; margin-top:16px; flex-wrap:wrap;">
          <button class="btn" type="submit">確認へ</button>
          <a class="btn btn-sub" href="first_times_list.php">キャンセル</a>
        </div>
      </form>
    </div>

    <div class="footer">© <?= date('Y') ?> はじめてログ</div>
  </div>
</body>
</html>