<?php

session_start();
header('Content-Type: application/json');
include '../../db/conexao.php';

//cria sessão de login do curso
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_papel'] !== 'admin') {
    echo json_encode([]);
    exit;
}

$nome = $_POST['nome'] ?? '';
$descricao = $_POST['descricao']?? '';

if(!$nome || !$descricao) {
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Preencha os campos!'
    ]);
}


$sql = "INSERT INTO cursos (nome, descricao, status) values ('$nome', '$descricao', '$status')";

if( mysqli_query($conn, $sql)) {
    echo json_encode([
        'status' => 'sucesso',
        'mensagem' => 'Curso cadastrado com sucesso!'
    ]);
} else {
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Erro ao cadastrar o curso!'
    ]);
}

?>