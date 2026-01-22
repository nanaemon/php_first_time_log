<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
session_start();

require_once __DIR__ . '/../app/functions.php';
$pdo = require __DIR__ . '/../app/db.php';

if (empty($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

$userId = (int)$_SESSION['user_id'];
$role = (string)($_SESSION['role'] ?? 'user');

if ($role === 'admin') {
  // 管理者：ユーザー名も表示
    $stmt = $pdo->query(
    "SELECT ft.*, u.email AS user_name
    FROM first_times ft
    INNER JOIN users u ON ft.user_id = u.id
    ORDER BY ft.done_date DESC, ft.id DESC
    LIMIT 200"
    );
} else {
  // 一般：自分の全記録 + 他人の公開（匿名表示）
  $stmt = $pdo->prepare(
    "SELECT ft.*
    FROM first_times ft
    WHERE
        ft.user_id = :uid1
        OR (ft.is_public = 1 AND ft.user_id != :uid2)
    ORDER BY ft.done_date DESC, ft.id DESC
    LIMIT 200"
  );
  $stmt->execute([
    ':uid1' => $userId,
    ':uid2' => $userId,
    ]);
}

$rows = $stmt->fetchAll();

function stars(int $n): string {
  $n = max(1, min(5, $n));
  return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
}
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/svg+xml" href="../favicon.svg?v=2">
  <title><?= h($title ?? 'はじめてログ') ?></title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="brand">はじめてログ</div>
      <div class="nav">
        <a href="first_times_list.php">一覧</a>
        <a href="first_times_create.php">新規登録</a>
        <a href="logout.php">ログアウト</a>
      </div>
    </div>

    <div class="card">
      <div style="display:flex; align-items:flex-end; justify-content:space-between; gap:12px; flex-wrap:wrap;">
        <div>
          <div class="h1" style="margin-bottom:6px;">一覧</div>
          <?php if ($role === 'admin'): ?>
            <p class="help" style="margin:0;">管理者として、すべての記録を表示しています。</p>
          <?php else: ?>
            <p class="help" style="margin:0;">あなたの記録と、匿名で公開されている他の人の記録を表示しています。</p>
          <?php endif; ?>
        </div>

        <!--
        <div style="display:flex; gap:10px; align-items:center;">
          <span class="badge">user_id: <?= h((string)$userId) ?></span>
          <span class="badge">role: <?= h($role) ?></span>
        </div>
        -->
      </div>

      <div style="margin-top:14px;">
        <a class="btn" href="first_times_create.php">＋ はじめてを登録</a>
      </div>

      <div style="margin-top:14px; overflow:auto;">
        <table class="table">
          <thead>
            <tr>
              <th style="min-width:110px;">日付</th>
              <th style="min-width:360px;">はじめて</th>
              <th style="min-width:120px;">気持ち</th>
              <th style="min-width:140px;">ジャンル</th>
              <th style="min-width:90px;">公開</th>
              <?php if ($role === 'admin'): ?>
                <th style="min-width:160px;">ユーザー</th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php if (!$rows): ?>
              <tr>
                <td colspan="<?= ($role === 'admin') ? 6 : 5 ?>" style="color:var(--muted); padding:14px 8px;">
                  まだ記録がありません。右上の「＋ はじめてを登録」から最初の一件を残そう。
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($rows as $r): ?>
                <?php
                  $isMine = ((int)$r['user_id'] === $userId);
                  $isPublic = ((int)$r['is_public'] === 1);
                ?>
                <tr>
                  <td><?= h((string)$r['done_date']) ?></td>

                  <td>
                    <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                      <div style="font-weight:600;"><?= h((string)$r['title']) ?></div>

                      <?php if ($role !== 'admin'): ?>
                        <?php if ($isMine): ?>
                          <span class="badge">自分</span>
                          <?php if ($isPublic): ?>
                            <span class="badge">公開</span>
                          <?php else: ?>
                            <span class="badge">非公開</span>
                          <?php endif; ?>
                        <?php else: ?>
                          <span class="badge">誰かの公開</span>
                        <?php endif; ?>
                      <?php endif; ?>
                    </div>

                    <div style="color:var(--muted); font-size:12px; margin-top:3px;">
                      <?= h((string)($r['created_at'] ?? '')) ?>
                    </div>
                  </td>

                  <td><?= h(stars((int)$r['feeling'])) ?></td>

                  <td>
                    <span class="badge"><?= h((string)$r['genre']) ?></span>
                  </td>

                  <td><?= $isPublic ? '公開' : '非公開' ?></td>

                  <?php if ($role === 'admin'): ?>
                    <td><?= h($r['user_name']) ?></td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="footer">© <?= date('Y') ?> はじめてログ</div>
  </div>
</body>
</html>
