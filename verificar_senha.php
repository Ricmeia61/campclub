<?php
// Confere se a senha digitada é a correta (usado pelo "olho" em Meus Dados). Limita tentativas por sessão.
require 'config.php';
header('Content-Type: application/json; charset=utf-8');
$u = usuario_atual($pdo);
if (!$u || $_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok()) { http_response_code(400); echo json_encode(['ok' => false, 'msg' => 'Requisição inválida.']); exit; }
$_SESSION['vs_erros'] = $_SESSION['vs_erros'] ?? 0;
if ($_SESSION['vs_erros'] >= 5) { echo json_encode(['ok' => false, 'msg' => 'Muitas tentativas. Saia e entre de novo.']); exit; }
if (password_verify($_POST['senha'] ?? '', $u['senha_hash'])) { $_SESSION['vs_erros'] = 0; echo json_encode(['ok' => true]); }
else { $_SESSION['vs_erros']++; echo json_encode(['ok' => false, 'msg' => 'Senha incorreta.']); }
