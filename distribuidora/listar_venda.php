<h1>Histórico de Vendas</h1>
<?php
    $sql = "SELECT 
                v.*, 
                c.nome_cliente, 
                f.nome_funcionario, 
                p.nome_produto 
            FROM venda AS v
            INNER JOIN cliente AS c ON v.cliente_id = c.id_cliente
            INNER JOIN funcionario AS f ON v.funcionario_id = f.id_funcionario
            INNER JOIN produto AS p ON v.produto_id = p.id_produto";
            
    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if($qtd > 0){
        print "<table class='table table-bordered table-hover'>";
        print "<tr><th>#</th><th>Data</th><th>Cliente</th><th>Produto</th><th>Valor</th><th>Ações</th></tr>";
        while($row = $res->fetch_object()){
            print "<tr>";
            print "<td>".$row->id_venda."</td>";
            print "<td>".date('d/m/Y', strtotime($row->data_venda))."</td>";
            print "<td>".$row->nome_cliente."</td>";
            print "<td>".$row->nome_produto."</td>";
            print "<td>R$ ".$row->valor_total."</td>";
            print "<td>
                    <button onclick=\"location.href='?page=editar_venda&id_venda=".$row->id_venda."';\" class='btn btn-success btn-sm'>Editar</button>
                    <button onclick=\"if(confirm('Excluir?')){location.href='?page=salvar_venda&acao=excluir&id_venda=".$row->id_venda."';}\" class='btn btn-danger btn-sm'>Excluir</button>
                   </td>";
            print "</tr>";
        }
        print "</table>";
    } else {
        print "<p class='alert alert-danger'>Nenhuma venda encontrada.</p>";
    }
?>