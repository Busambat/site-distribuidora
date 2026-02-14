<?php
    // $_REQUEST["acao"] pega o valor do campo hidden (cadastrar, editar ou excluir)
    switch ($_REQUEST["acao"]) {
        
        case 'cadastrar':

            // Recebe o nome digitado no input name="nome_produto"
            $nome       = $_POST["nome_produto"];
            
            // Aqui recebemos os IDs (números) que foram selecionados nos selects
            $categoria  = $_POST["categoria_id"]; 
            $marca      = $_POST["marca_id"];     
            $fornecedor = $_POST["fornecedor_id"];
            
            // Recebe os valores numéricos
            $custo      = $_POST["preco_custo"];
            $venda      = $_POST["preco_venda"];
            $qtd        = $_POST["qtd_estoque"];

            // Cria o comando sql que será enviado ao banco
            // INSERT INTO (insira dentro da tabela produto - nesse caso), 
            // "VALUES" insere os valores das variáveis PHP que pegamos acima
            $sql = "INSERT INTO produto (
                        nome_produto, 
                        categoria_id, 
                        marca_id, 
                        fornecedor_id, 
                        preco_custo, 
                        preco_venda, 
                        qtd_estoque
                    ) VALUES (
                        '{$nome}', 
                        '{$categoria}', 
                        '{$marca}', 
                        '{$fornecedor}', 
                        '{$custo}', 
                        '{$venda}', 
                        '{$qtd}'
                    )";

            // Executa o SQL no banco
            $res = $conn->query($sql);

            // Se funcionou ($res é verdadeiro), avisa e volta pra lista
            if($res==true){
                print "<script>alert('Produto cadastrado com sucesso!');</script>";
                print "<script>location.href='?page=listar_produto';</script>";
            }else{
                print "<script>alert('Erro ao cadastrar');</script>";
                print "<script>location.href='?page=listar_produto';</script>";
            }
            break;
        
        case 'editar':
            
            // Recebe os dados do formulário
            $id         = $_POST["id_produto"]; // Importante! Precisamos saber QUAL atualizar
            $nome       = $_POST["nome_produto"];
            $categoria  = $_POST["categoria_id"];
            $marca      = $_POST["marca_id"];
            $fornecedor = $_POST["fornecedor_id"];
            $custo      = $_POST["preco_custo"];
            $venda      = $_POST["preco_venda"];
            $qtd        = $_POST["qtd_estoque"];

            // Cria o comando SQL de atualização
            $sql = "UPDATE produto SET 
                        nome_produto='{$nome}',
                        categoria_id='{$categoria}',
                        marca_id='{$marca}',
                        fornecedor_id='{$fornecedor}',
                        preco_custo='{$custo}',
                        preco_venda='{$venda}',
                        qtd_estoque='{$qtd}'
                    WHERE id_produto=".$id;

            // Executa
            $res = $conn->query($sql);

            // Redireciona
            if($res==true){
                print "<script>alert('Produto editado com sucesso!');</script>";
                print "<script>location.href='?page=listar_produto';</script>";
            }else{
                print "<script>alert('Não foi possível editar');</script>";
                print "<script>location.href='?page=listar_produto';</script>";
            }
            break;

        case 'excluir':

            // Pega o ID que veio pelo link (?id_produto=5)
            $sql = "DELETE FROM produto WHERE id_produto=".$_REQUEST["id_produto"];
            
            // Executa a exclusão
            $res = $conn->query($sql);
            
            //
            if($res==true){
                print "<script>alert('Excluído com sucesso!');</script>";
                print "<script>location.href='?page=listar_produto';</script>";
            }else{
                print "<script>alert('Não foi possível excluir.');</script>";
                print "<script>location.href='?page=listar_produto';</script>";
            }
            break; 
    }
?>