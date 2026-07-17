<?php
require_once "../../conexao.php";

if(isset($_POST['id_locacao'])){
    $id_locacao = $_POST['id_locacao'];
}
if(isset($_POST['id_cliente'])){
    $id_cliente = $_POST['id_cliente'];
}
if(isset($_POST['id_jogo'])){
    $id_jogo = $_POST['id_jogo'];
}
if(isset($_POST['data_locacao'])){
    $data_locacao = $_POST['data_locacao'];
}
if(isset($_POST['data_devolucao'])){
    $data_devolucao = $_POST['data_devolucao'];
}
if(isset($_POST['devolvido'])){
    $devolvido = $_POST['devolvido'];
}

$data_locacao = $_POST['data_locacao'];
$data_devolucao = $_POST['data_devolucao'];

session_start();

if ($data_devolucao < $data_locacao) {
    $_SESSION['erro'] = "A data de devolução não pode ser anterior à data de locação.";
    header("Location: ../view/cadastrar.php");
    exit;
}

$sql = "INSERT INTO locacoes
(id_cliente, id_jogo, data_locacao, data_devolucao, devolvido)
VALUES (?, ?, ?, ?, ?)";

$stmt = $con->prepare($sql);
$stmt->bind_param(
    "iissi",
    $id_cliente,
    $id_jogo,
    $data_locacao,
    $data_devolucao,
    $devolvido
);

$stmt->execute();


    $sqlUpdate = "UPDATE jogos
              SET copias_disponiveis = copias_disponiveis - 1
              WHERE id_jogo = ?";

$stmtUpdate = $con->prepare($sqlUpdate);
$stmtUpdate->bind_param("i", $id_jogo);
$stmtUpdate->execute();
header('Location: ../view/listar.php');
?>