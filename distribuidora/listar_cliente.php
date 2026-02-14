<h1>Listar Clientes</h1>
<?php
    $sql = "SELECT * FROM cliente";
    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0){
        print "<table class='table table-bordered table-hover'>";
        print "<tr><th>#</th><th>Nome</th><th>CPF/CNPJ</th><th>Telefone</th><th>Email</th><th>Ações</th></tr>";
        while($row = $res->fetch_object()){
            print "<tr>";
            print "<td>".$row->id_cliente."</td>";
            print "<td>".$row->nome_cliente."</td>";
            print "<td>".$row->cpf_cnpj_cliente."</td>";
            print "<td>".$row->telefone_cliente."</td>";
            print "<td>".$row->email_cliente."</td>";
            print "<td>
                    <button onclick=\"location.href='?page=editar_cliente&id_cliente=".$row->id_cliente."';\" class='btn btn-success btn-sm'>Editar</button>
                    <button onclick=\"if(confirm('Excluir?')){location.href='?page=salvar_cliente&acao=excluir&id_cliente=".$row->id_cliente."';}\" class='btn btn-danger btn-sm'>Excluir</button>
                   </td>";
            print "</tr>";
        }
        print "</table>";
    } else {
        print "<p class='alert alert-danger'>Não encontrou resultados.</p>";
    }
?>