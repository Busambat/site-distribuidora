<h1>Listar Categorias</h1>
<?php
    $sql = "SELECT * FROM categoria";
    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0){
        print "<table class='table table-bordered table-hover'>";
        print "<tr><th>#</th><th>Nome</th><th>Ações</th></tr>";
        while($row = $res->fetch_object()){
            print "<tr>";
            print "<td>".$row->id_categoria."</td>";
            print "<td>".$row->nome_categoria."</td>";
            print "<td>
                    <button onclick=\"location.href='?page=editar_categoria&id_categoria=".$row->id_categoria."';\" class='btn btn-success btn-sm'>Editar</button>
                    <button onclick=\"if(confirm('Excluir?')){location.href='?page=salvar_categoria&acao=excluir&id_categoria=".$row->id_categoria."';}\" class='btn btn-danger btn-sm'>Excluir</button>
                   </td>";
            print "</tr>";
        }
        print "</table>";
    } else {
        print "<p class='alert alert-danger'>Não encontrou resultados.</p>";
    }
?>