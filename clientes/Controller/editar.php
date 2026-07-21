<?php
require_once '../../conexao.php';

if (isset($_POST['id_cliente'])) {
    $id = $_POST['id_cliente']; 
}

if (isset($_POST['nome'])) {
    $nome = $_POST['nome'];
}

if (isset($_POST['email'])) {
    $email = $_POST['email'];
}

if (isset($_POST['telefone'])) {
    $telefone = $_POST['telefone'];
}

 if (!empty($id)
        ) {
        $sql = "UPDATE clientes SET nome = '$nome', email = '$email', telefone = '$telefone' WHERE id_cliente = '$id'";
        $update = $con->query($sql);
        if($update) {
            header("location: ../view/listar.php");
            exit;
        }  
    }
?>