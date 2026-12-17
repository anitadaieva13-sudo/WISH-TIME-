<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

$host = 'sql212.infinityfree.com';
$db   = 'if0_43694842_if0_43694842_wishtime';
$user = 'if0_43694842';
$pass = 'ВАШ_ПАРОЛЬ_ОТ_VPANEL'; // тот, что входите в панель InfinityFree

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'error'=>'DB connection failed']);
  exit;
}
$conn->set_charset('utf8mb4');

$action = $_GET['action'] ?? '';
$raw = file_get_contents('php://input');
$data = json_decode($raw, true) ?: [];

function respond($arr){ echo json_encode($arr); exit; }

if ($action === 'register') {
  $name  = trim($data['name'] ?? '');
  $email = strtolower(trim($data['email'] ?? ''));
  $pass  = $data['pass'] ?? '';
  if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 4)
    respond(['ok'=>false,'error'=>'Некорректные данные']);

  $stmt = $conn->prepare('SELECT id FROM users WHERE email=?');
  $stmt->bind_param('s', $email); $stmt->execute(); $stmt->store_result();
  if ($stmt->num_rows > 0) respond(['ok'=>false,'error'=>'Email уже зарегистрирован']);
  $stmt->close();

  $hash = password_hash($pass, PASSWORD_DEFAULT);
  $stmt = $conn->prepare('INSERT INTO users (name,email,pass_hash) VALUES (?,?,?)');
  $stmt->bind_param('sss', $name, $email, $hash);
  $stmt->execute(); $stmt->close();

  respond(['ok'=>true,'user'=>['name'=>$name,'email'=>$email]]);
}

if ($action === 'login') {
  $email = strtolower(trim($data['email'] ?? ''));
  $pass  = $data['pass'] ?? '';
  $stmt = $conn->prepare('SELECT name, pass_hash FROM users WHERE email=?');
  $stmt->bind_param('s', $email); $stmt->execute();
  $stmt->bind_result($name, $hash);
  if (!$stmt->fetch()) respond(['ok'=>false,'error'=>'Неверный email или пароль']);
  $stmt->close();
  if (!password_verify($pass, $hash)) respond(['ok'=>false,'error'=>'Неверный email или пароль']);
  respond(['ok'=>true,'user'=>['name'=>$name,'email'=>$email]]);
}

respond(['ok'=>false,'error'=>'Unknown action']);