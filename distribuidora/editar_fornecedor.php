<h1>Editar Fornecedor</h1>
<?php
    $sql = "SELECT * FROM fornecedor WHERE id_fornecedor=".$_REQUEST["id_fornecedor"];
    $res = $conn->query($sql);
    $row = $res->fetch_object();
?>
<form action="?page=salvar_fornecedor" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id_fornecedor" value="<?php print $row->id_fornecedor; ?>">
    <div class="mb-3">
        <label>Nome</label>
        <input type="text" name="nome_fornecedor" value="<?php print $row->nome_fornecedor; ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>CNPJ</label>
        <input type="text" name="cnpj_fornecedor" value="<?php print $row->cnpj_fornecedor; ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>Telefone</label>
        <input type="text" name="telefone_fornecedor" value="<?php print $row->telefone_fornecedor; ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>Cidade</label>
        <input type="text" name="cidade_fornecedor" value="<?php print $row->cidade_fornecedor; ?>" class="form-control">
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
</form>