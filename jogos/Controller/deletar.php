<?php
include_once "../../conexao.php";
if(isset($_GET['id_jogo'])) {
    $id = $_GET['id_jogo'];
    $stmt = $con->prepare("DELETE FROM jogos WHERE id_jogo = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header('location: ../view/listar.php');
}

?>