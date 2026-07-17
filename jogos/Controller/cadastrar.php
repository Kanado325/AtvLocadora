<?php
require_once "../../conexao.php";

if(isset($_POST['titulo'])){
    $titulo = $_POST['titulo'];
}

if(isset($_POST['plataforma'])){
    $plataforma = $_POST['plataforma'];
}

if(isset($_POST['copias_disponiveis'])){
    $copias_disponiveis = $_POST['copias_disponiveis'];
}
$sql = "INSERT INTO jogos (titulo, plataforma, copias_disponiveis)
        VALUES (?, ?, ?)";
        
$stmt = $con->prepare($sql);
    $stmt->bind_param("sss", $titulo, $plataforma, $copias_disponiveis);

if ($stmt->execute()) {
        header("Location: ../view/listar.php");
        exit;
    } else {
        echo "Erro ao cadastrar: " . $stmt->error;
    }

    $stmt->close();
?>