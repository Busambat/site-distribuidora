<h1>Listar Funcionários</h1>
<?php
    $sql = "SELECT * FROM funcionario";
    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0){
        print "<table class='table table-bordered table-hover'>";
        print "<tr><th>#</th><th>Nome</th><th>CPF</th><th>Telefone</th><th>Ações</th></tr>";
        while($row = $res->fetch_object()){
            print "<tr>";
            print "<td>".$row->id_funcionario."</td>";
            print "<td>".$row->nome_funcionario."</td>";
            print "<td>".$row->cpf_funcionario."</td>";
            print "<td>".$row->telefone_funcionario."</td>";
            print "<td>
                    <button onclick=\"location.href='?page=editar_funcionario&id_funcionario=".$row->id_funcionario."';\" class='btn btn-success btn-sm'>Editar</button>
                    <button onclick=\"if(confirm('Excluir?')){location.href='?page=salvar_funcionario&acao=excluir&id_funcionario=".$row->id_funcionario."';}\" class='btn btn-danger btn-sm'>Excluir</button>
                   </td>";
            print "</tr>";
        }
        print "</table>";
    } else {
        print "<p class='alert alert-danger'>Não encontrou resultados.</p>";
    }
?>