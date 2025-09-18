<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Conteúdos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Menu de Navegação do Admin -->
    <?php
        include 'menu_admin.php';
    ?>

    <div class="container mt-4">
        <h2>Gerenciar Tópicos do Cursos</h2>
        <form id="formConteudos" class="mb-4">
            <div class="row g-2">

                <div class="col-md-1">
                    <select id="tipo" class="form-select">
                        <option value="texto">Texto</option>
                        <option value="video">Vídeo</option>
                    </select>
                </div>
                <div class="col-md-3"><input type="text" class="form-control" id="conteudo" placeholder="Conteúdo..." require></div>
                
                
                <div class="col-md-1"><button type="submit" class="btn btn-primary 2-100">Salvar</button></div>
            </div>
        </form>

        <div id="mensagem"></div>

        <table id="tabelaConteudos" class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tipo</th>
                    <th>Conteúdo</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody></tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        const baseURL = "/2IDS/ProjetoUniCorp/";
        const topicoId = <?php echo $topico_id; ?>;

        function carregarConteudos() {
            $.get(baseURL + "api/admin/topicos_listar.php?id= " + topicoId, function(lista){
                const tbody = $('#tabelaConteudos tbody');
                tbody.empty();
                lista.forEach(u => {
                    tbody.append(`
                    <tr>
                        <td>${u.id}</td>
                        <td>${u.titulo}</td>
                        <td>${u.ordem}</td>
                        <td> 
                            <button class="btn btn-warning btn-sm" onclick="editarTopico(${u.id}, '${u.titulo}', '${u.ordem}')">Editar</button>
                            <button class="btn btn-danger btn-sm" onclick="excluirTopico(${u.id})">Excluir</button>
                            <button class="btn btn-primary btn-sm" onclick="conteudos('${u.id}')">Conteúdos</button>
                            
                        </td>
                    </tr>`)
                });
            }, 'json');
        }

        $('#formCursos').on('submit', function(e){
            e.preventDefault();
            $.post(baseURL + "api/admin/topicos_adicionar.php", {
                titulo: $('#titulo').val(),
                ordem: $('#ordem').val()
            }, function(res) {
                $('#mensagem').html(`<div class="alert alert-${res.status=='sucesso'?'success':'danger'}">${res.mensagem}</div>`);
                carregarTopicos();
                $('#formTopicos')[0].reset();
            }, 'json');
        });

        function excluirTopico (id) {
            if(confirm("Deseja excluir esse tópico?")){
                $.post(baseURL + "api/admin/topicos_excluir.php", {id}, function(res){
                    $('#mensagem').html(`<div class="alert alert-${res.status=='sucesso'?'success':'danger'}">${res.mensagem}</div>`);
                    carregarTopicos();
                }, 'json');
            }
        }

        function editarTopico(id, titulo, ordem){
            $('#titulo').val(titulo);
            $('#ordem').val(ordem);
            $('#formTopicos').off('submit').on('submit', function(e){
                e.preventDefault();
                $.post(baseURL + "api/admin/topicos_editar.php", {
                    id,
                    titulo: $('#titulo').val(),
                    ordem: $('#ordem').val()
                
                }, function(res){
                    $('#mensagem').html(`<div class="alert alert-${res.status=='sucesso'?'success':'danger'}">${res.mensagem}</div>`);
                    carregarTopicos();
                    $('#formTopicos')[0].reset();
                    $('#formTopicos').off('submit').on('submit', function(e){
                        e.preventDefault();
                        $.post(baseURL + "api/admin/topicos_adicionar.php", {titulo, ordem});
                    });
                }, 'json');
            });
        }

        $(document).ready(() => carregarTopicos());
    </script>

</body>
</html>