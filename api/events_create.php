<?php
require_once __DIR__.'/../inc/db.php';
$data = json_decode(file_get_contents('php://input'), true);
header('Content-Type: application/json');
if (!$data) { echo json_encode(['ok'=>false,'err'=>'no json']); exit; }
$user_id = $data['user_id'] ?? null;
$equipment_code = $data['equipment_code'] ?? null;
$action = $data['action'] ?? 'check_out';
$source = $data['source'] ?? 'device';
if (!$equipment_code) { echo json_encode(['ok'=>false,'err'=>'missing equipment_code']); exit; }
$eq = $pdo->prepare('SELECT id FROM equipment WHERE equipment_code=? LIMIT 1'); $eq->execute([$equipment_code]); $er=$eq->fetch();
if (!$er) { echo json_encode(['ok'=>false,'err'=>'not found']); exit; }
$pdo->prepare('INSERT INTO events (user_id,equipment_id,source,action,notes) VALUES (?,?,?,?,?)')->execute([$user_id,$er['id'],$source,$action,$data['notes'] ?? '']);
$pdo->prepare('UPDATE equipment SET status=? WHERE id=?')->execute([($action=='check_out')?'checked_out':'available',$er['id']]);
echo json_encode(['ok'=>true]);
