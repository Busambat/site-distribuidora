<?php
    switch ($_REQUEST["acao"]) {
        case 'cadastrar':
            $sql = "INSERT INTO venda (data_venda, cliente_id, funcionario_id, produto_id, valor_total) 
                    VALUES ('".$_POST["data_venda"]."', '".$_POST["cliente_id"]."', '".$_POST["funcionario_id"]."', '".$_POST["produto_id"]."', '".$_POST["valor_total"]."')";
            $res = $conn->query($sql);
            if($res==true){
                print "<script>location.href='?page=listar_venda';</script>";
            } else {
                print "<script>alert('Erro');</script>";
                print "<script>location.href='?page=listar_venda';</script>";
            }
            break;
        case 'editar':
            $sql = "UPDATE venda SET 
                        data_venda='".$_POST["data_venda"]."',
                        cliente_id='".$_POST["cliente_id"]."',
                        funcionario_id='".$_POST["funcionario_id"]."',
                        produto_id='".$_POST["produto_id"]."',
                        valor_total='".$_POST["valor_total"]."'
                    WHERE id_venda=".$_POST["id_venda"];
            $res = $conn->query($sql);
            if($res==true){
                print "<script>location.href='?page=listar_venda';</script>";
            } else {
                print "<script>alert('Erro');</script>";
                print "<script>location.href='?page=listar_venda';</script>";
            }
            break;
        case 'excluir':
            $sql = "DELETE FROM venda WHERE id_venda=".$_REQUEST["id_venda"];
            $res = $conn->query($sql);
            if($res==true){
                print "<script>location.href='?page=listar_venda';</script>";
            } else {
                print "<script>alert('Erro');</script>";
                print "<script>location.href='?page=listar_venda';</script>";
            }
            break;
    }
?>