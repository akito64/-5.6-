<?php
require_once __DIR__ . '/inc/auth.php';
require_role('teacher');

$user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
$status  = $_POST['status'] ?? '';
$today   = date('Y-m-d');

$ok = in_array($status, ['present','absent','late','leave'], true);

if (!$user_id || !$ok) {
  http_response_code(400);
  echo "不正な入力です";
  exit;
}

// 当日分をUPSERT
$sql = "INSERT INTO attendance (user_id, status, att_date)
        VALUES (:uid, :st, :d)
        ON DUPLICATE KEY UPDATE status = VALUES(status)";
$stmt = $pdo->prepare($sql);
$stmt->execute([':uid'=>$user_id, ':st'=>$status, ':d'=>$today]);

header('Location: /teacher_view.php');