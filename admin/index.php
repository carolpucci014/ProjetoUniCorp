<?php require_once '../auth/verifica_admin.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Painel Principal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <header>
        <!-- Menu de Navegação -->
        <?php include 'menu_admin.php';
            
        ?>
    </header>

    <h1>Admin - Painel Principal</h1>

    <div class="container mt-4">
        <div class="card shadow-sm mb-4">
            <div class="card-body d-flex align-items-center">

                <!-- Avatar -->

                <img src="	https://cdn.jsdelivr.net/gh/alohe/avatars/png/upstream_20.png" class="rounded-cicle me-3" alt="Avatar" whidth="60" height="60">

                <div>
                    <h5 class="mb-0">Olá, <?php echo $_SESSION['usuario_nome']?></h5>
                    <small class="text-muted">E-mail: <?php echo $_SESSION['usuario_email']?></small>
                </div>

                <!--Botao Ver Perfil -->

                <div class="ms-auto">
                    <a href="perfil.php" class="btn btn-outline-primary btn-sm">Ver Perfil</a>
                </div>
            </div>
        </div>


        <!-- Atalho rapidos-->
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <a href="usuarios.php" class="btn btn-outline-dark w-100">Gestão de Usuários</a>

            </div>

            <div class="col-md-4 mb-3">
                <a href="cursos.php" class="btn btn-outline-dark w-100">Gestão de Cursos</a>

            </div>

            <div class="col-md-4 mb-3">
                <a href="reltorios.php" class="btn btn-outline-dark w-100">Gestão de Relatórios</a>

            </div>

        </div>
    </div>
</body>
</html>