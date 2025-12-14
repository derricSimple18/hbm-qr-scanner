<?php
require_once __DIR__.'/inc/db.php';
session_start();
if (!isset($_SESSION['user'])) { http_response_code(403); echo 'Unauthorized'; exit; }

// read filters from GET or POST
$from = $_REQUEST['from'] ?? null;
$to = $_REQUEST['to'] ?? null;
$equipment_code = $_REQUEST['equipment_code'] ?? null;

$sql = "SELECT e.id, e.created_at, COALESCE(u.name,'') AS user_name, COALESCE(eq.equipment_code,'') AS equipment_code, COALESCE(eq.name,'') AS equipment_name, e.action, e.source, e.notes FROM events e LEFT JOIN users u ON e.user_id=u.id LEFT JOIN equipment eq ON e.equipment_id=eq.id";

$where = [];
$params = [];

if ($from) {
    $where[] = 'e.created_at >= ?';
    $params[] = $from . ' 00:00:00';
}
if ($to) {
    $where[] = 'e.created_at <= ?';
    $params[] = $to . ' 23:59:59';
}
if ($equipment_code) {
    $where[] = 'eq.equipment_code = ?';
    $params[] = $equipment_code;
}
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY e.id DESC';

$stmt = $pdo->prepare($sql); $stmt->execute($params); $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$filename = 'hbm_events_' . date('Ymd_His') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);
$out = fopen('php://output','w');
fputcsv($out, ['ID','Timestamp','User','Equipment Code','Equipment Name','Action','Source','Notes']);
foreach($rows as $r) fputcsv($out, [$r['id'],$r['created_at'],$r['user_name'],$r['equipment_code'],$r['equipment_name'],$r['action'],$r['source'],$r['notes']]);
fclose($out); exit;
