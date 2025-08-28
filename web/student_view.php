<?php
require_once __DIR__ . '/inc/auth.php';
require_login();
if ($_SESSION['user']['role'] !== 'student') {
  header('Location: /dashboard.php'); exit;
}

$uid = (int)$_SESSION['user']['id'];
$labels = [
  'present' => '出席',
  'absent'  => '欠席',
  'late'    => '遅刻',
  'leave'   => '早退',
];

$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT status FROM attendance WHERE user_id=:u AND att_date=:d LIMIT 1");
$stmt->execute([':u'=>$uid, ':d'=>$today]);
$today_status = $stmt->fetchColumn();

$hist = $pdo->prepare("SELECT att_date, status FROM attendance WHERE user_id=:u ORDER BY att_date DESC LIMIT 14");
$hist->execute([':u'=>$uid]);
$rows = $hist->fetchAll();
?>
<!doctype html>
<html lang="ja">
<meta charset="utf-8">
<title>生徒用 - AttendMate</title>
<link rel="stylesheet" href="/assets/styles.css">

<body>
    <div class="container">
        <h1>生徒用</h1>
        <p><a href="/logout.php">ログアウト</a></p>

        <h2>本日のステータス（<?=h($today)?>）</h2>
        <p class="today">
            <?= $today_status ? h($labels[$today_status]) : '未登録（先生に確認してください）' ?>
        </p>

        <h2>最近の履歴</h2>
        <table>
            <thead>
                <tr>
                    <th>日付</th>
                    <th>ステータス</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?=h($r['att_date'])?></td>
                    <td><?=h($labels[$r['status']])?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>

</html>