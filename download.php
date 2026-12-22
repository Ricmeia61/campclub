<?php
require 'config.php';
$u = exigir_login($pdo);
$q = $pdo->prepare('SELECT * FROM documentos WHERE id = ?');
$q->execute([(int)($_GET['id'] ?? 0)]);
$d = $q->fetch();
$path = $d ? __DIR__ . '/uploads/' . basename($d['arquivo']) : '';
if (!$d || !is_file($path) || !((int)$d['usuario_id'] === (int)$u['id'] || pode_alto_escalao($u))) {
    http_response_code(404); die('Arquivo não encontrado.');
}
$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
$mimes = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'png' => 'image/png'];
header('Content-Type: ' . ($mimes[$ext] ?? 'application/octet-stream'));
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: inline; filename="documento-' . (int)$d['id'] . '.' . $ext . '"');
header('Content-Length: ' . filesize($path));
readfile($path);
