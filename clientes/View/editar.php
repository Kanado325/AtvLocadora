<?php
require_once "../../conexao.php";

if(isset($_GET['id_cliente'])) {

    $id = $_GET['id_cliente'];

    $sql = "SELECT * FROM clientes WHERE id_cliente = '$id'";

    $result = $con->query($sql);

    $row = $result->fetch_assoc();

}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Cliente</title>


<style>

    /* Reset */
    * {
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Segoe UI', Arial, sans-serif;
    }


    /* Fundo */
    body {

        min-height:100vh;

        display:flex;

        justify-content:center;

        align-items:center;


        background:
        linear-gradient(135deg,#21051b,#4a0b3b,#88176a);


        color:white;

        overflow:hidden;

    }



    /* Luz */
    body::before {

        content:"";

        position:absolute;

        width:450px;

        height:450px;


        background:#f383d7;


        border-radius:50%;


        filter:blur(150px);


        opacity:.25;


        animation:movimento 7s infinite alternate;

    }



    @keyframes movimento {

        from {

            transform:translate(-200px,-100px);

        }


        to {

            transform:translate(200px,100px);

        }

    }



    /* Container */
    .container {

        position:relative;


        width:420px;


        padding:40px;


        background:
        rgba(45,5,35,.75);


        backdrop-filter:blur(15px);


        border-radius:20px;


        border:
        1px solid rgba(243,131,215,.25);



        box-shadow:
        0 0 35px rgba(243,131,215,.25);



        animation:entrada .8s ease;

    }



    @keyframes entrada {

        from {

            opacity:0;

            transform:translateY(-40px);

        }


        to {

            opacity:1;

            transform:translateY(0);

        }

    }



    /* Voltar */
    .voltar {

        display:inline-block;


        margin-bottom:20px;


        color:#f383d7;


        text-decoration:none;


        font-size:17px;


        font-weight:bold;


        transition:.3s;

    }



    .voltar:hover {

        color:white;


        transform:translateX(-5px);

    }



    /* Titulo */
    h1 {

        text-align:center;


        color:#f383d7;


        font-size:36px;


        margin-bottom:30px;


        text-shadow:
        0 0 15px #f383d7;

    }



    /* Formulario */
    .formulario {

        display:flex;


        flex-direction:column;


        gap:18px;

    }



    /* Campos */
    .form-group {

        display:flex;


        flex-direction:column;

    }



    /* Labels */
    label {

        color:#ffd8f4;


        font-weight:bold;


        margin-bottom:8px;

    }



    /* Inputs */
    input {


        width:100%;


        padding:14px;


        border-radius:12px;


        border:1px solid rgba(243,131,215,.25);


        outline:none;


        background:#3b1231;


        color:white;


        font-size:16px;


        transition:.3s;

    }



    input:focus {


        border-color:#f383d7;


        box-shadow:
        0 0 20px rgba(243,131,215,.5);

    }



    /* Botão */
    .btn-salvar {


        width:100%;


        margin-top:10px;


        padding:14px;


        border:none;


        border-radius:12px;


        cursor:pointer;


        background:
        linear-gradient(90deg,#88176a,#f383d7);



        color:white;


        font-size:17px;


        font-weight:bold;


        transition:.3s;



        box-shadow:
        0 5px 20px rgba(243,131,215,.35);

    }



    .btn-salvar:hover {


        transform:scale(1.06);


        box-shadow:
        0 0 30px #f383d7;

    }



    .btn-salvar::before {

        content:"👤 ";

    }



    /* Responsivo */
    @media(max-width:500px){

        .container {

            width:90%;

            padding:30px 20px;

        }


        h1 {

            font-size:28px;

        }

    }

</style>


</head>


<body>


<div class="container">


    <a href="../../index.php" class="voltar">
        ← Voltar
    </a>


    <h1>
        Editar Cliente
    </h1>



    <form action="../controller/editar.php" method="POST" class="formulario">


        <div class="form-group">

            <label for="nome">
                Nome
            </label>


            <input 
                type="text" 
                name="nome" 
                id="nome"
                value="<?= htmlspecialchars($row['nome'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >

        </div>



        <div class="form-group">

            <label for="email">
                E-mail
            </label>


            <input 
                type="email" 
                name="email" 
                id="email"
                value="<?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >

        </div>



        <div class="form-group">

            <label for="telefone">
                Telefone
            </label>


            <input 
                type="text" 
                name="telefone" 
                id="telefone"
                value="<?= htmlspecialchars($row['telefone'], ENT_QUOTES, 'UTF-8') ?>"
            >

        </div>



        <input 
            type="hidden" 
            name="id_cliente" 
            value="<?= $id ?>"
        >



        <button type="submit" class="btn-salvar">
            Editar Cliente
        </button>


    </form>


</div>


</body>

</html>