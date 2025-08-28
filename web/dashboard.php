<?php
require_once __DIR__ . '/inc/auth.php';
require_login();
$role = $_SESSION['user']['role'];
if ($role === 'teacher') {
  header('Location: /teacher_view.php'); exit;
} else {
  header('Location: /student_view.php'); exit;
}