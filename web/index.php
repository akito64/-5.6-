<?php
require_once __DIR__ . '/inc/auth.php';
if (current_user()) {
  header('Location: /dashboard.php');
  exit;
} else {
  header('Location: /login.php');
  exit;
}