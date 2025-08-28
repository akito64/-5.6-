<?php
session_start();
date_default_timezone_set('Asia/Tokyo');

require_once __DIR__ . '/db.php';

function current_user() {
  return $_SESSION['user'] ?? null;
}

function require_login() {
  if (!current_user()) {
    header('Location: /login.php');
    exit;
  }
}

function require_role($role) {
  require_login();
  if (($_SESSION['user']['role'] ?? null) !== $role) {
    http_response_code(403);
    echo "権限がありません。";
    exit;
  }
}

function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
