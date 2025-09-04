<?php
session_start();
header('Content-Type: application/json');
include '../../db/conexao.php';

// Cria sessão de login do usuário
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_papel'] !== 'admin') {
    echo json_encode([]);
    exit;
}

$sql = "SELECT id, nome, email, papel FROM usuarios ORDER BY id DESC";
$res = mysqli_query($conn, $sql);

if (!$res) {
    echo json_encode(['erro' => 'Erro ao executar a consulta']);
    exit;
}

$usuarios = [];
// Pega todos os resultados de $res
while ($row = mysqli_fetch_assoc($res)) {
    $usuarios[] = $row;
}

// Vai retornar todo o resultado de usuarios
echo json_encode($usuarios);

?>