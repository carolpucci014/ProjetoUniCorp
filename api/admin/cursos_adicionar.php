<?php

    session_start();
    header('Content-Type: application/json');
    include '../../db/conexao.php';

    if(!isset($_SESSION['usuario_id']) || $_SESSION['usuario_papel']!== 'admin'){
        echo json_encode([]);
        exit;
    }

    $nome = $_POST['nome'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $status = $_POST['status'] ?? '';

    if(!$nome || !$descricao){
        echo json_encode([
            'status' => 'erro',
            'mensagem' => 'Preencha todos os campos!'
        ]);
        exit;
    }

    $sql = "INSERT INTO cursos (nome, descricao, status) VALUES ('$nome', '$descricao', '$status')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            'status' => 'sucesso',
            'mensagem' => 'Curso cadastrado com sucesso!'
        ]);
    }

    else {
        echo json_encode([
            'status' => 'erro',
            'mensagem' => 'Erro ao adicionar usuário.'
        ]);
    }

    ?>