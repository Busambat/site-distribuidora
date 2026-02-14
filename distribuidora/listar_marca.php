<h1>Listar Marcas</h1>
<?php
    $sql = "SELECT * FROM marca";
    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0){
        print "<table class='table table-bordered table-hover'>";
        print "<tr><th>#</th><th>Nome</th><th>Ações</th></tr>";
        while($row = $res->fetch_object()){
            print "<tr>";
            print "<td>".$row->id_marca."</td>";
            print "<td>".$row->nome_marca."</td>";
            print "<td>
                    <button onclick=\"location.href='?page=editar_marca&id_marca=".$row->id_marca."';\" class='btn btn-success btn-sm'>Editar</button>
                    <button onclick=\"if(confirm('Excluir?')){location.href='?page=salvar_marca&acao=excluir&id_marca=".$row->id_marca."';}\" class='btn btn-danger btn-sm'>Excluir</button>
                   </td>";
            print "</tr>";
        }
        print "</table>";
    } else {
        print "<p class='alert alert-danger'>Não encontrou resultados.</p>";
    }
?>