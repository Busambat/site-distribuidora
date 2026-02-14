<h1>Cadastrar Produto</h1>

<!-- Abre o formulário -->
<form action="?page=salvar_produto" method="POST">
<!-- Com action "?page=salvar_produto" o formulário ao ser enviado vai para a mesma URL -->
<!-- method="POST" faz os dados (do formulário) enviados não aparecerem na URL -->

    <input type="hidden" name="acao" value="cadastrar">
    <!-- type="hidden" deixa um campo oculto que envia chave/valor -->
    <!-- name="acao" e value="cadastrar" é usado no script que recebe dados para saber qual ação executar (cadastrar, editar, listar) -->

    <!-- Div nome do produto -->
    <div class="mb-3">
        <label>Nome do Produto</label>
        <input type="text" name="nome_produto" class="form-control" required>
        <!-- Campo input de texto para o nome do produto, onde "name" é o nome do campo que será usado no "$_POST['nome_produto']' no php
         e "class" o que estiliza o input com base no bootstrap -->
         
    </div>

    <!-- Div categoria -->
    <div class="mb-3">
        <label>Categoria</label>
        <select name="categoria_id" class="form-control" required>
        <!-- "Select" cria uma caixa de seleção (drop-down) e "name" envia o valor selecionado através do método POST -->

            <option value="">--- Selecione uma Categoria ---</option>
            <!-- Cria uma opção padrão vazia -->

            <?php

                // Cria a string "sql" que seleciona todas as colunas da tabela selecionada, ou seja, buscamos todas as categorias do banco para o usuário escolher
                $sql = "SELECT * FROM categoria";

                // Cria a variável "res" que guarda a lista de categorias retornada do banco, onde executa-se o pedido (query) no objeto de conexão (conn)
                $res = $conn->query($sql);
                
                // While executa enquanto tiver categorias na lista, onde
                // "fetch_object()" pega uma linha da lista e joga na váriavel "row"
                while($row = $res->fetch_object()){
                // Logo, cada linha vira um objeto

                    // O "value" é o ID que o computador verá, e o que é inserido depois é o que o usuário irá ver
                    print "<option value='".$row->id_categoria."'>".$row->nome_categoria."</option>";
                    // Cria uma option para cada categoria lida 
                    // Ex.: "<option value='1'>Petiscos</option>"
                }
            ?>
        </select>
    </div>

    <!-- Div marca -->
    <div class="mb-3">
        <label>Marca</label>
        <select name="marca_id" class="form-control" required>

            <!-- Opção padrão vazia -->
            <option value="">--- Selecione uma Marca ---</option>

            <?php

                // Busca todas as marcas na lista
                $sql = "SELECT * FROM marca"; // Query para pegar a marca
                $res = $conn->query($sql); // Executa a query e guarda o resultado

                // Cria uma opção para cada marca percorrida
                while($row = $res->fetch_object()){ // Loop pelas linhas retornadas
                    print "<option value='".$row->id_marca."'>".$row->nome_marca."</option>"; // Gera as opções a serem selecionadas para o usuário
                }
            ?>
        </select>
    </div>

    <!-- Div fornecedor -->
    <div class="mb-3">
        <label>Fornecedor</label>
        <select name="fornecedor_id" class="form-control" required>

            <!-- Opção padrão vazia -->
            <option value="">--- Selecione um Fornecedor ---</option>

            <?php

                // Busca todas os fornecedores na lista
                $sql = "SELECT * FROM fornecedor"; // Pedido para pegar o fornecedor
                $res = $conn->query($sql); // Executa o pedido e armazena o resultado

                // Percorre todos os fornecedores que foram retornados e cria opções para cada um
                while($row = $res->fetch_object()){
                    print "<option value='".$row->id_fornecedor."'>".$row->nome_fornecedor."</option>";
                }
            ?>
        </select>
    </div>

    <!-- Div preço de custo -->
    <div class="mb-3">
        <label>Preço de Custo</label>
        <input type="number" step="0.01" name="preco_custo" class="form-control">
        <!-- Campo numérico (type="number") para o preço de custo, onde "step" define as duas casas decimais e "name" recebe o valor inserido dentro da variável estipulada
         por meio do método POST -->
        
    </div>

    <!-- Div preço de venda -->
    <div class="mb-3">
        <label>Preço de Venda</label>
        <input type="number" step="0.01" name="preco_venda" class="form-control">
        <!-- "preco_venda" recebe o valor inserido dentro do formulário -->

    </div>

    <!-- Div quantidade em estoque -->
    <div class="mb-3">
        <label>Quantidade em Estoque</label>
        <input type="number" name="qtd_estoque" class="form-control">
        <!-- "qtd_estoque" recebe o valor inserido dentro do formulário -->

    </div>

    <!-- Div para criar o botão (submit) que envia o formulário -->
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Salvar Produto</button>
    </div>
</form>