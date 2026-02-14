<h1>Listar Produtos</h1>

<?php

    // p.* -> pega todas as colunas da tabela produto
    // c.nome_categoria -> pega só o nome da categoria
    // m.nome_marca -> pega só o nome da marca
    // f.nome_fornecedor -> pega só o nome da fornecedor
    
    $sql = "SELECT 
                p.*, 
                c.nome_categoria, 
                m.nome_marca, 
                f.nome_fornecedor 
            FROM produto AS p
            INNER JOIN categoria AS c ON p.categoria_id = c.id_categoria
            INNER JOIN marca AS m ON p.marca_id = m.id_marca
            INNER JOIN fornecedor AS f ON p.fornecedor_id = f.id_fornecedor"; 
            // Como o produto tem um campo categoria.id (fk) e a tabela categoria tem id_categoria (pk) significa que aquele produto pertence aquela categoria
            // Mostra o nome da marca, o nome da categoria e o nome do fornecedor, não apenas números

    // Executa a busca no banco
    $res = $conn->query($sql);
    
    // Conta quantos produtos achou (quantas linhas vieram)
    $qtd = $res->num_rows;

    // Caso haja produtos mostra quantos produtos foram encontrados
    if($qtd > 0){
        print "<p>Encontrou <b>$qtd</b> produtos.</p>";
        
        // Cria o cabeçalho da tabela
        print "<table class='table table-bordered table-hover'>";
            print "<tr>";
            print "<th>#</th>";
            print "<th>Nome</th>";
            print "<th>Marca</th>";
            print "<th>Categoria</th>";
            print "<th>Fornecedor</th>";
            print "<th>Preço Venda</th>";
            print "<th>Estoque</th>";
            print "<th>Ações</th>";
            print "</tr>";
        
        // Loop para cada produto encontrado
        // fetch_object() pega uma linha do banco e transforma em objeto
        while($row = $res->fetch_object()){
            print "<tr>";
            print "<td>".$row->id_produto."</td>";
            print "<td>".$row->nome_produto."</td>";
            
            // Estamos exibindo o nome da marca, não o ID, graças ao comando SQL (JOIN)
            print "<td>".$row->nome_marca."</td>";
            print "<td>".$row->nome_categoria."</td>";
            print "<td>".$row->nome_fornecedor."</td>";
            
            print "<td>R$ ".$row->preco_venda."</td>";
            print "<td>".$row->qtd_estoque."</td>";
            
            // Botão de excluir
            print "<td>
                    <button onclick=\"location.href='?page=editar_produto&id_produto=".$row->id_produto."';\" class='btn btn-success btn-sm'>Editar</button>
                    <button onclick=\"if(confirm('Tem certeza que deseja excluir?')){location.href='?page=salvar_produto&acao=excluir&id_produto=".$row->id_produto."';}else{false;}\" class='btn btn-danger btn-sm'>Excluir</button>
                   </td>";
            print "</tr>";
        }
        print "</table>";

    // Caso não encontre nenhum produto
    }else{
        print "<p class='alert alert-danger'>Nenhum produto encontrado!</p>";
    }
?>