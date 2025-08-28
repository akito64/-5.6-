<?php
require_once __DIR__ . '/inc/auth.php';
require_role('teacher');

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// 生徒一覧
$students = $pdo->query("SELECT id, username FROM users WHERE role='student' ORDER BY username")->fetchAll();

// 今日の登録状況を取得
$today = date('Y-m-d');
$att = $pdo->prepare("SELECT user_id, status FROM attendance WHERE att_date = :d");
$att->execute([':d' => $today]);
$map = [];
foreach ($att as $row) { $map[$row['user_id']] = $row['status']; }

$labels = [
  'present' => '出席',
  'absent'  => '欠席',
  'late'    => '遅刻',
  'leave'   => '早退',
];
?>
<!doctype html>
<html lang="ja">
<meta charset="utf-8">
<title>教師用 - AttendMate</title>
<link rel="stylesheet" href="/assets/styles.css">

<body>
    <div class="container">
        <h1>教師用 - 本日（<?=h($today)?>）の出席管理</h1>
        <p><a href="/logout.php">ログアウト</a></p>

        <?php if ($flash): ?>
        <p class="flash"><?=h($flash)?></p>
        <?php endif; ?>

        <section class="card" style="margin-bottom:16px;">
            <h2>新規生徒登録</h2>
            <form method="post" action="/create_student.php" class="inline">
                <label>ユーザー名</label>
                <input name="username" required pattern="[A-Za-z0-9_]{3,32}" title="英数字と_ 3〜32文字">
                <label>パスワード</label>
                <input name="password" type="password" required minlength="6">
                <button type="submit">追加</button>
            </form>
            <p style="font-size:.9rem;color:#6b7280;margin-top:6px;">
                ※ 初回は教師がアカウントを作成し、生徒にユーザー名と仮パスワードを伝えてください。
            </p>
        </section>

        <table>
            <thead>
                <tr>
                    <th>生徒</th>
                    <th>現在ステータス</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $s): 
        $cur = $map[$s['id']] ?? '未登録';
      ?>
                <tr>
                    <td><?=h($s['username'])?></td>
                    <td><?=h($cur === '未登録' ? $cur : $labels[$cur])?></td>
                    <td>
                        <form method="post" action="/submit.php" class="inline">
                            <input type="hidden" name="user_id" value="<?= (int)$s['id'] ?>">
                            <select name="status" required>
                                <option value="">--選択--</option>
                                <option value="present">出席</option>
                                <option value="absent">欠席</option>
                                <option value="late">遅刻</option>
                                <option value="leave">早退</option>
                            </select>
                            <button type="submit">保存</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>

</html>