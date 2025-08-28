<?php
require_once __DIR__ . '/inc/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim((string)($_POST['username'] ?? ''));
  $password = (string)($_POST['password'] ?? '');

  if ($username !== '' && $password !== '') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if ($user) {

      $stmt = $pdo->prepare("SELECT SHA2(:p,256) AS ph");
      $stmt->execute([':p' => $password]);
      $hash = $stmt->fetchColumn();

      if ($hash === $user['password_sha256']) {
        $_SESSION['user'] = ['id'=>$user['id'], 'username'=>$user['username'], 'role'=>$user['role']];
        header('Location: /dashboard.php');
        exit;
      }
    }
    $error = 'ユーザー名またはパスワードが違います';
  } else {
    $error = '入力してください';
  }
}
?>
<!doctype html>
<html lang="ja">
<meta charset="utf-8">
<title>ログイン - AttendMate</title>
<link rel="stylesheet" href="/assets/styles.css">

<body>
    <div class="container">
        <h1>出席管理ログイン</h1>
        <?php if ($error): ?><p class="error"><?=h($error)?></p><?php endif; ?>
        <form method="post">
            <label>ユーザー名</label>
            <input name="username" required>
            <label>パスワード</label>
            <input name="password" type="password" required>
            <button type="submit">ログイン</button>
        </form>
        <p>（初期ユーザー）教師: mrsmith / teacher123、生徒: alice or bob / student123</p>
    </div>
</body>

</html>