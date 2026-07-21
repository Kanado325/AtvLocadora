<?php
require_once '../../conexao.php';

if (isset($_POST['id_jogo'])) {
    $id = $_POST['id_jogo']; 
}

if (isset($_POST['titulo'])) {
    $titulo = $_POST['titulo'];
}

if (isset($_POST['plataforma'])) {
    $plataforma = $_POST['plataforma'];
}

if (isset($_POST['copias_disponiveis'])) {
    $copias_disponiveis = $_POST['copias_disponiveis'];
}

 if (!empty($id)
        ) {
        $sql = "UPDATE jogos SET titulo = '$titulo', plataforma = '$plataforma',
        copias_disponiveis = '$copias_disponiveis' WHERE id_jogo = '$id'";
        $update = $con->query($sql);
        if($update) {
            header("location: ../view/listar.php");
            exit;
        }  
    }
?>