<?php
    switch ($_REQUEST["acao"]) {
        case 'cadastrar':
            $sql = "INSERT INTO funcionario (nome_funcionario, cpf_funcionario, telefone_funcionario, email_funcionario) 
                    VALUES ('".$_POST["nome_funcionario"]."', '".$_POST["cpf_funcionario"]."', '".$_POST["telefone_funcionario"]."', '".$_POST["email_funcionario"]."')";
            $res = $conn->query($sql);
            if($res==true){
                print "<script>location.href='?page=listar_funcionario';</script>";
            } else {
                print "<script>alert('Erro');</script>";
                print "<script>location.href='?page=listar_funcionario';</script>";
            }
            break;
        case 'editar':
            $sql = "UPDATE funcionario SET 
                        nome_funcionario='".$_POST["nome_funcionario"]."',
                        cpf_funcionario='".$_POST["cpf_funcionario"]."',
                        telefone_funcionario='".$_POST["telefone_funcionario"]."',
                        email_funcionario='".$_POST["email_funcionario"]."'
                    WHERE id_funcionario=".$_POST["id_funcionario"];
            $res = $conn->query($sql);
            if($res==true){
                print "<script>location.href='?page=listar_funcionario';</script>";
            } else {
                print "<script>alert('Erro');</script>";
                print "<script>location.href='?page=listar_funcionario';</script>";
            }
            break;
        case 'excluir':
            $sql = "DELETE FROM funcionario WHERE id_funcionario=".$_REQUEST["id_funcionario"];
            $res = $conn->query($sql);
            if($res==true){
                print "<script>location.href='?page=listar_funcionario';</script>";
            } else {
                print "<script>alert('Erro');</script>";
                print "<script>location.href='?page=listar_funcionario';</script>";
            }
            break;
    }
?>