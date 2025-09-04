<?php

session_start();
header('Content-Type: application/json');
include '../../db/conexao.php';

//cria sessão de login do usuário
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_papel'] !== 'admin') {
    echo json_encode([]);
    exit;
}

$id = $_POST['id'] ?? 0;

//checa se o id ta certo
if (!$id) {
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'ID inválido!'
    ]);
    exit;
}

$sql = "DELETE FROM cursos WHERE id=$id";

//exclui o usuario selecionado no banco de dados tb
if (mysqli_query($conn, $sql)) {
    //se der certo
    echo json_encode([
        'status' => 'sucesso',
        'mensagem' => 'Curso excluido com sucesso!'
    ]);
} else {
    //se der errado
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Erro ao excluir o curso!'
    ]);
}

?>