<h1>Editar Categoria</h1>
<?php
    $sql = "SELECT * FROM categoria WHERE id_categoria=".$_REQUEST["id_categoria"];
    $res = $conn->query($sql);
    $row = $res->fetch_object();
?>
<form action="?page=salvar_categoria" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id_categoria" value="<?php print $row->id_categoria; ?>">
    <div class="mb-3">
        <label>Nome da Categoria</label>
        <input type="text" name="nome_categoria" value="<?php print $row->nome_categoria; ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
</form>