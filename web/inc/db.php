<?php
// DB接続（PDO）
$host = getenv('APP_DB_HOST') ?: 'db';
$dbname = getenv('APP_DB_NAME') ?: 'attendmate';
$user = getenv('APP_DB_USER') ?: 'attend_user';
$pass = getenv('APP_DB_PASS') ?: 'changeme_app';

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (PDOException $e) {
  http_response_code(500);
  echo "DB接続エラー: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
  exit;
}
