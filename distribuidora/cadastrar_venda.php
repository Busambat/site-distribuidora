<h1>Nova Venda</h1>
<form action="?page=salvar_venda" method="POST">
    <input type="hidden" name="acao" value="cadastrar">
    
    <div class="mb-3">
        <label>Data</label>
        <input type="date" name="data_venda" class="form-control" value="<?php echo date('Y-m-d'); ?>">
    </div>

    <div class="mb-3">
        <label>Cliente</label>
        <select name="cliente_id" class="form-control" required>
            <option>Selecione...</option>
            <?php
                $res = $conn->query("SELECT * FROM cliente");
                while($row = $res->fetch_object()){
                    print "<option value='".$row->id_cliente."'>".$row->nome_cliente."</option>";
                }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Funcionário</label>
        <select name="funcionario_id" class="form-control" required>
            <option>Selecione...</option>
            <?php
                $res = $conn->query("SELECT * FROM funcionario");
                while($row = $res->fetch_object()){
                    print "<option value='".$row->id_funcionario."'>".$row->nome_funcionario."</option>";
                }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Produto</label>
        <select name="produto_id" class="form-control" required>
            <option>Selecione...</option>
            <?php
                $res = $conn->query("SELECT * FROM produto");
                while($row = $res->fetch_object()){
                    print "<option value='".$row->id_produto."'>".$row->nome_produto." (R$ ".$row->preco_venda.")</option>";
                }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Valor Total (R$)</label>
        <input type="number" step="0.01" name="valor_total" class="form-control">
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Registrar Venda</button>
    </div>
</form>