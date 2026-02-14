<?php
    switch ($_REQUEST["acao"]) {
        case 'cadastrar':
            $sql = "INSERT INTO cliente (nome_cliente, cpf_cnpj_cliente, telefone_cliente, email_cliente, endereco_cliente, nasc_cliente) 
                    VALUES ('".$_POST["nome_cliente"]."', '".$_POST["cpf_cnpj_cliente"]."', '".$_POST["telefone_cliente"]."', '".$_POST["email_cliente"]."', '".$_POST["endereco_cliente"]."', '".$_POST["nasc_cliente"]."')";
            $res = $conn->query($sql);
            if($res==true){
                print "<script>location.href='?page=listar_cliente';</script>";
            } else {
                print "<script>alert('Erro');</script>";
                print "<script>location.href='?page=listar_cliente';</script>";
            }
            break;
        case 'editar':
            $sql = "UPDATE cliente SET 
                        nome_cliente='".$_POST["nome_cliente"]."',
                        cpf_cnpj_cliente='".$_POST["cpf_cnpj_cliente"]."',
                        telefone_cliente='".$_POST["telefone_cliente"]."',
                        email_cliente='".$_POST["email_cliente"]."',
                        endereco_cliente='".$_POST["endereco_cliente"]."',
                        nasc_cliente='".$_POST["nasc_cliente"]."'
                    WHERE id_cliente=".$_POST["id_cliente"];
            $res = $conn->query($sql);
            if($res==true){
                print "<script>location.href='?page=listar_cliente';</script>";
            } else {
                print "<script>alert('Erro');</script>";
                print "<script>location.href='?page=listar_cliente';</script>";
            }
            break;
        case 'excluir':
            $sql = "DELETE FROM cliente WHERE id_cliente=".$_REQUEST["id_cliente"];
            $res = $conn->query($sql);
            if($res==true){
                print "<script>location.href='?page=listar_cliente';</script>";
            } else {
                print "<script>alert('Erro');</script>";
                print "<script>location.href='?page=listar_cliente';</script>";
            }
            break;
    }
?>