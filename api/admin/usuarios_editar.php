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
$nome = $_POST['nome'] ?? '';
$email = $_POST['email']?? '';
$senha = $_POST['senha']?? '';
$papel = $_POST['papel']?? '';

if (!$id || !$nome || !$email){
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Preencha todos os campos obrigatórios'
    ]);
    exit;

}

$update = "UPDATE usuarios SET nome='$nome', email='$email', papel='$papel' WHERE id=$id";
if ($senha) {
    $update .= ", senha='$senha'";
}

$update .= "WHERE id=$id";

//vai atualizar o banco de dados com os updates
if (mysqli_query($conn, $update)) {
    //se for vdd
    echo json_encode([
        'status' => 'sucesso',
        'mensagem' => 'Usuário atualizado com sucesso'
    ]);

} else {
    //se for erro
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Erro ao atualizar Usuário!'
    ]);

}
?>