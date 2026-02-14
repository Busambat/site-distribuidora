<?php
    switch ($_REQUEST["acao"]) {
        case 'cadastrar':
            $sql = "INSERT INTO fornecedor (nome_fornecedor, cnpj_fornecedor, telefone_fornecedor, cidade_fornecedor) 
                    VALUES ('".$_POST["nome_fornecedor"]."', '".$_POST["cnpj_fornecedor"]."', '".$_POST["telefone_fornecedor"]."', '".$_POST["cidade_fornecedor"]."')";
            $res = $conn->query($sql);
            if($res==true){
                print "<script>location.href='?page=listar_fornecedor';</script>";
            } else {
                print "<script>alert('Erro');</script>";
                print "<script>location.href='?page=listar_fornecedor';</script>";
            }
            break;
        case 'editar':
            $sql = "UPDATE fornecedor SET 
                        nome_fornecedor='".$_POST["nome_fornecedor"]."',
                        cnpj_fornecedor='".$_POST["cnpj_fornecedor"]."',
                        telefone_fornecedor='".$_POST["telefone_fornecedor"]."',
                        cidade_fornecedor='".$_POST["cidade_fornecedor"]."'
                    WHERE id_fornecedor=".$_POST["id_fornecedor"];
            $res = $conn->query($sql);
            if($res==true){
                print "<script>location.href='?page=listar_fornecedor';</script>";
            } else {
                print "<script>alert('Erro');</script>";
                print "<script>location.href='?page=listar_fornecedor';</script>";
            }
            break;
        case 'excluir':
            $sql = "DELETE FROM fornecedor WHERE id_fornecedor=".$_REQUEST["id_fornecedor"];
            $res = $conn->query($sql);
            if($res==true){
                print "<script>location.href='?page=listar_fornecedor';</script>";
            } else {
                print "<script>alert('Erro');</script>";
                print "<script>location.href='?page=listar_fornecedor';</script>";
            }
            break;
    }
?>