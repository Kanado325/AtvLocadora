<?php
session_start();
require_once "../../conexao.php";

$id_locacao = $_POST['id_locacao'] ?? '';
$id_cliente = $_POST['id_cliente'] ?? '';
$id_jogo = $_POST['id_jogo'] ?? '';
$data_locacao = $_POST['data_locacao'] ?? '';
$data_devolucao = $_POST['data_devolucao'] ?? '';
$devolvido = $_POST['devolvido'] ?? 0;

if (empty($id_locacao)) {
    $_SESSION['erro'] = "ID da locação não informado.";
    header("Location: ../view/listar.php");
    exit;
}

if (!empty($data_locacao) && !empty($data_devolucao)) {

    $inicio = new DateTime($data_locacao);
    $fim = new DateTime($data_devolucao);

    if ($fim < $inicio) {
        $_SESSION['erro'] = "A data de devolução não pode ser anterior à data de locação.";
        header("Location: ../view/editar.php");
        exit;
    }
}

$sql = "UPDATE locacoes 
        SET id_cliente = ?, 
            id_jogo = ?,
            data_locacao = ?,
            data_devolucao = ?,
            devolvido = ?
        WHERE id_locacao = ?";

$stmt = $con->prepare($sql);

$stmt->bind_param(
    "iissii",
    $id_cliente,
    $id_jogo,
    $data_locacao,
    $data_devolucao,
    $devolvido,
    $id_locacao
);

if ($stmt->execute()) {
    header("Location: ../view/listar.php");
    exit;
} else {
    echo "Erro ao atualizar: " . $stmt->error;
}

$stmt->close();
$con->close();
?>