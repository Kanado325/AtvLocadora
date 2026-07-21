<?php
include_once "../../conexao.php";
if(isset($_GET['id_cliente'])) {
    $id = $_GET['id_cliente'];
    $stmt = $con->prepare("DELETE FROM clientes WHERE id_cliente = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header('location: ../view/listar.php');
}

?>