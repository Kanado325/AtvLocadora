<?php
include_once "../../conexao.php";

if (isset($_GET['id_locacao'])) {

    $id_locacao = $_GET['id_locacao'];

    $stmt = $con->prepare("SELECT id_jogo FROM locacoes WHERE id_locacao = ?");
    $stmt->bind_param("i", $id_locacao);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $id_jogo = $row['id_jogo'];

        $stmt = $con->prepare("
            UPDATE jogos 
            SET copias_disponiveis = copias_disponiveis + 1 
            WHERE id_jogo = ?
        ");
        $stmt->bind_param("i", $id_jogo);
        $stmt->execute();

        $stmt = $con->prepare("DELETE FROM locacoes WHERE id_locacao = ?");
        $stmt->bind_param("i", $id_locacao);
        $stmt->execute();
    }

    header('Location: ../view/listar.php');
    exit;
}
?>