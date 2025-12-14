<?php
require_once __DIR__.'/inc/db.php';
$code = trim($_GET['code'] ?? '');
header('Content-Type: application/json');
if ($code === '') { echo json_encode(['ok'=>false,'msg'=>'empty']); exit; }
$stmt = $pdo->prepare('SELECT 1 FROM equipment WHERE equipment_code = ? LIMIT 1');
$stmt->execute([$code]);
$exists = $stmt->fetchColumn() ? true : false;
echo json_encode(['ok'=>true,'exists'=>$exists]);
