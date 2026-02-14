<h1>Editar Produto</h1>

<?php

    // Pegando o ID que veio pelo link (listar_produto.php)
    $sql = "SELECT * FROM produto WHERE id_produto=" . $_REQUEST["id_produto"];
    
    // Executa a busca
    $res = $conn->query($sql);
    
    // Transforma o resultado em um objeto
    $row = $res->fetch_object();
?>

<!-- Formulário -->
<form action="?page=salvar_produto" method="POST">
    
    <input type="hidden" name="acao" value="editar">
    
    <input type="hidden" name="id_produto" value="<?php print $row->id_produto; ?>">
    <!-- id_produto envia qual produto irá sofrer edição -->

    <!-- Div nome do produto -->
    <div class="mb-3">
        <label>Nome do Produto</label>
        <input type="text" name="nome_produto" value="<?php print $row->nome_produto; ?>" class="form-control" required>
        <!-- Campo já vem preenchido com o valor atual do produto -->

    </div>

    <!-- Div categoria -->
    <div class="mb-3">
        <label>Categoria</label>
        <select name="categoria_id" class="form-control" required>
            <option>--- Selecione ---</option>
            <?php
                // Busca todas as categorias disponíveis
                $res_cat = $conn->query("SELECT * FROM categoria");

                while($row_cat = $res_cat->fetch_object()){

                    // Se o ID dessa categoria da lista ($row_cat->id) for igual
                    // ao ID da categoria salva no produto ($row->categoria_id) coloca selected
                    if($row_cat->id_categoria == $row->categoria_id){

                        print "<option value='".$row_cat->id_categoria."' selected>".$row_cat->nome_categoria."</option>";

                    } else {

                        // Senão, imprime normal
                        print "<option value='".$row_cat->id_categoria."'>".$row_cat->nome_categoria."</option>";
                    }
                }
            ?>
        </select>
    </div>

    <!-- Div marca -->
    <div class="mb-3">
        <label>Marca</label>
        <select name="marca_id" class="form-control" required>
            <option>--- Selecione ---</option>
            <?php
                $res_marca = $conn->query("SELECT * FROM marca");
                
                while($row_marca = $res_marca->fetch_object()){

                    // Compara se a marca da lista é a mesma marca do produto
                    if($row_marca->id_marca == $row->marca_id){
                        print "<option value='".$row_marca->id_marca."' selected>".$row_marca->nome_marca."</option>";
                    } else {
                        print "<option value='".$row_marca->id_marca."'>".$row_marca->nome_marca."</option>";
                    }
                }
            ?>
        </select>
    </div>

    <!-- Div fornecedor -->
    <div class="mb-3">
        <label>Fornecedor</label>
        <select name="fornecedor_id" class="form-control" required>
            <option>--- Selecione ---</option>
            <?php
                $res_forn = $conn->query("SELECT * FROM fornecedor");
                
                while($row_forn = $res_forn->fetch_object()){
                    if($row_forn->id_fornecedor == $row->fornecedor_id){
                        print "<option value='".$row_forn->id_fornecedor."' selected>".$row_forn->nome_fornecedor."</option>";
                    } else {
                        print "<option value='".$row_forn->id_fornecedor."'>".$row_forn->nome_fornecedor."</option>";
                    }
                }
            ?>
        </select>
    </div>

    <!-- Div preço de custo -->
    <div class="mb-3">
        <label>Preço Custo</label>
        <input type="number" step="0.01" name="preco_custo" value="<?php print $row->preco_custo; ?>" class="form-control">
    </div>

    <!-- Div preço de venda -->
    <div class="mb-3">
        <label>Preço Venda</label>
        <input type="number" step="0.01" name="preco_venda" value="<?php print $row->preco_venda; ?>" class="form-control">
    </div>

    <!-- Div quantidade no estoque -->
    <div class="mb-3">
        <label>Quantidade Estoque</label>
        <input type="number" name="qtd_estoque" value="<?php print $row->qtd_estoque; ?>" class="form-control">
    </div>

    <!-- Botão de salvar -->
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
    </div>
</form>