<?php
require_once "../../conexao.php";

if(isset($_POST['nome'])){
    $nome = $_POST['nome'];
}

if(isset($_POST['email'])){
    $email = $_POST['email'];
}

if(isset($_POST['telefone'])){
    $telefone = $_POST['telefone'];
}
$sql = "INSERT INTO clientes (nome, email, telefone)
        VALUES (?, ?, ?)";

$stmt = $con->prepare($sql);
    $stmt->bind_param("sss", $nome, $email, $telefone);

if ($stmt->execute()) {
        header("Location: ../view/listar.php");
        exit;
    } else {
        echo "Erro ao cadastrar: " . $stmt->error;
    }

    $stmt->close();
?>