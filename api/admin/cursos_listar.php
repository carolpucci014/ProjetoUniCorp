<?php
session_start();
header('Content-Type: application/json');
include '../../db/conexao.php';

//cria sessão de login do usuário
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_papel'] !== 'admin') {
    echo json_encode([]);
    exit;
}

$sql = "SELECT id, nome, descricao, status FROM cursos ORDER BY id DESC";
$res = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($res);

$cursos = [];
//quebra resultado do res
while ($row = mysqli_fetch_assoc($res)) {
    $cursos[] = $row;

}
//vai retornar todo o resultado de usuarios
echo json_encode($cursos);

?>