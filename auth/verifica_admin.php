<?php

//auth/verifica_admin.php

session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_papel'] !== 'admin'){
    header('Location: /2IDS/ProjetoUnicorp/index.html');
    exit;
}
?>