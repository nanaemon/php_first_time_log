<?php
declare(strict_types=1);

function h(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function redirect(string $relativePath): never {
  // 先頭スラッシュ禁止：必ず相対で渡す
  header('Location: ' . $relativePath);
  exit;
}
