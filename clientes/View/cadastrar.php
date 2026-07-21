<?php
require_once "../../conexao.php";

$query = "SELECT * FROM clientes";

$result = $con->query($query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Cliente</title>
</head>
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



    /* Luz animada */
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



    /* Título */
    h1 {

        text-align:center;


        color:#f383d7;


        font-size:36px;


        margin-bottom:30px;


        text-shadow:
        0 0 15px #f383d7;

    }



    /* Formulário */
    .formulario {

        display:flex;


        flex-direction:column;


        gap:20px;

    }



    /* Grupo */
    .form-group {

        display:flex;


        flex-direction:column;

    }



    /* Labels */
    label {

        color:#ffd8f4;


        font-size:16px;


        font-weight:bold;


        margin-bottom:8px;

    }



    /* Inputs */
    input {


        width:100%;


        padding:14px;


        border-radius:12px;


        border:
        1px solid rgba(243,131,215,.25);



        outline:none;


        background:#3b1231;


        color:white;


        font-size:16px;


        transition:.3s;

    }



    input::placeholder {

        color:#d9a3c8;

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



    /* Ícone */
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
<body>
    <div class="container">

        <a href="../../index.php" class="voltar">← Voltar</a>

        <h1>Cadastro de Cliente</h1>
        <form action="../controller/cadastrar.php" method="POST" class="formulario">

            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" name="nome" id="nome" required>
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" name="email" id="email" required>
            </div>

            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="text" name="telefone" id="telefone" placeholder="+XX (XX) XXXXXX-XXXX.">
            </div>

            <button type="submit" class="btn-salvar">
                Salvar 
            </button>

        </form>

        

    </div>
</body>
</html>