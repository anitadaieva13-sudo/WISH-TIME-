<?php
header('Content-Type: application/json; charset=utf-8');
$file = __DIR__ . '/content.json';
$TOKEN = 'wishtime-admin-2026';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  if (is_file($file)) { header('Content-Type: application/json; charset=utf-8'); readfile($file); }
  else { echo json_encode(['title'=>'Добро пожаловать!','subtitle'=>'Зачем вы сегодня к нам?','news'=>[]], JSON_UNESCAPED_UNICODE); }
  exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok'=>false,'error'=>'Method not allowed']); exit; }

$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data) || ($data['token'] ?? '') !== $TOKEN) { http_response_code(403); echo json_encode(['ok'=>false,'error'=>'Forbidden']); exit; }
unset($data['token']);

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo json_encode(['ok'=>true]);