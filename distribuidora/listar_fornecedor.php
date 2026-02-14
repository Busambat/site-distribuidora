<h1>Listar Fornecedores</h1>
<?php
    $sql = "SELECT * FROM fornecedor";
    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0){
        print "<table class='table table-bordered table-hover'>";
        print "<tr><th>#</th><th>Nome</th><th>CNPJ</th><th>Telefone</th><th>Cidade</th><th>Ações</th></tr>";
        while($row = $res->fetch_object()){
            print "<tr>";
            print "<td>".$row->id_fornecedor."</td>";
            print "<td>".$row->nome_fornecedor."</td>";
            print "<td>".$row->cnpj_fornecedor."</td>";
            print "<td>".$row->telefone_fornecedor."</td>";
            print "<td>".$row->cidade_fornecedor."</td>";
            print "<td>
                    <button onclick=\"location.href='?page=editar_fornecedor&id_fornecedor=".$row->id_fornecedor."';\" class='btn btn-success btn-sm'>Editar</button>
                    <button onclick=\"if(confirm('Excluir?')){location.href='?page=salvar_fornecedor&acao=excluir&id_fornecedor=".$row->id_fornecedor."';}\" class='btn btn-danger btn-sm'>Excluir</button>
                   </td>";
            print "</tr>";
        }
        print "</table>";
    } else {
        print "<p class='alert alert-danger'>Não encontrou resultados.</p>";
    }
?>