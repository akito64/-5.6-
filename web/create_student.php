<?php
require_once __DIR__ . '/inc/auth.php';
require_role('teacher');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo "Method Not Allowed";
  exit;
}

$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if (!preg_match('/\A[a-zA-Z0-9_]{3,32}\z/', $username)) {
  $_SESSION['flash'] = 'ユーザー名は英数字と_ 3〜32文字で入力してください。';
  header('Location: /teacher_view.php'); exit;
}
if (strlen($password) < 6) {
  $_SESSION['flash'] = 'パスワードは6文字以上にしてください。';
  header('Location: /teacher_view.php'); exit;
}

// 既存チェック
$exists = $pdo->prepare('SELECT 1 FROM users WHERE username = :u LIMIT 1');
$exists->execute([':u' => $username]);
if ($exists->fetchColumn()) {
  $_SESSION['flash'] = 'そのユーザー名は既に利用されています。';
  header('Location: /teacher_view.php'); exit;
}


$hash = hash('sha256', $password);
$ins = $pdo->prepare('INSERT INTO users (username, password_sha256, role) VALUES (:u, :p, "student")');
try {
  $ins->execute([':u' => $username, ':p' => $hash]);
  $_SESSION['flash'] = "生徒「{$username}」を追加しました。";
} catch (Throwable $e) {
  $_SESSION['flash'] = '登録に失敗しました。管理者に連絡してください。';
}
header('Location: /teacher_view.php');