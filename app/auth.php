<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

function require_login(): void {
  if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
  }
  if (empty($_SESSION['user_id'])) {
    redirect('login.php');
  }
}

function is_admin(): bool {
  if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
  }
  return (($_SESSION['role'] ?? '') === 'admin');
}

function current_user_id(): int {
  if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
  }
  return (int)($_SESSION['user_id'] ?? 0);
}
