<?php
// Conexão com o MySQL do XAMPP (padrão: usuário root, senha vazia)
session_start();

$host = 'localhost';
$db   = 'campclub';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Erro de conexão: ' . htmlspecialchars($e->getMessage()) .
        '<br>Verifique se o MySQL está ligado no XAMPP e se importou o database.sql.');
}

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function exigir_login() {
    if (empty($_SESSION['usuario_id'])) { header('Location: login.php'); exit; }
}

function cabecalho($titulo) {
    echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>' . h($titulo) . ' - Campclub</title>
    <link rel="stylesheet" href="style.css"></head><body><div class="card">
    <h1>Campclub <small>v0.0.1</small></h1><h2>' . h($titulo) . '</h2>';
}
function rodape() { echo '</div></body></html>'; }
