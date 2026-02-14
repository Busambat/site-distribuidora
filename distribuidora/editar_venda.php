<h1>Editar Venda</h1>
<?php
    $sql = "SELECT * FROM venda WHERE id_venda=".$_REQUEST["id_venda"];
    $res = $conn->query($sql);
    $row = $res->fetch_object();
?>
<form action="?page=salvar_venda" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id_venda" value="<?php print $row->id_venda; ?>">

    <div class="mb-3">
        <label>Data</label>
        <input type="date" name="data_venda" value="<?php print $row->data_venda; ?>" class="form-control">
    </div>

    <div class="mb-3">
        <label>Cliente</label>
        <select name="cliente_id" class="form-control">
            <?php
                $res_c = $conn->query("SELECT * FROM cliente");
                while($row_c = $res_c->fetch_object()){
                    $sel = ($row_c->id_cliente == $row->cliente_id) ? "selected" : "";
                    print "<option value='".$row_c->id_cliente."' $sel>".$row_c->nome_cliente."</option>";
                }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Funcionário</label>
        <select name="funcionario_id" class="form-control">
            <?php
                $res_f = $conn->query("SELECT * FROM funcionario");
                while($row_f = $res_f->fetch_object()){
                    $sel = ($row_f->id_funcionario == $row->funcionario_id) ? "selected" : "";
                    print "<option value='".$row_f->id_funcionario."' $sel>".$row_f->nome_funcionario."</option>";
                }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Produto</label>
        <select name="produto_id" class="form-control">
            <?php
                $res_p = $conn->query("SELECT * FROM produto");
                while($row_p = $res_p->fetch_object()){
                    $sel = ($row_p->id_produto == $row->produto_id) ? "selected" : "";
                    print "<option value='".$row_p->id_produto."' $sel>".$row_p->nome_produto."</option>";
                }
            ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Valor Total</label>
        <input type="number" step="0.01" name="valor_total" value="<?php print $row->valor_total; ?>" class="form-control">
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
</form>