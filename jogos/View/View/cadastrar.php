<?php
require_once "../../conexao.php";

$query = "SELECT * FROM jogos";

$result = $con->query($query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Jogos</title>
</head>
<style>
    /* Reset */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Arial, sans-serif;
    }


    /* Fundo */
    body {

        min-height: 100vh;

        display: flex;

        justify-content: center;

        align-items: center;

        background: linear-gradient(135deg, #020617, #0b1f3a, #102a56);

        color: white;

        overflow: hidden;
    }



    /* Brilho de fundo */
    body::before {

        content: "";

        position: absolute;

        width: 450px;

        height: 450px;

        background: #2563eb;

        border-radius: 50%;

        filter: blur(160px);

        opacity: 0.25;

        animation: movimento 7s infinite alternate;

    }



    @keyframes movimento {

        from {

            transform: translate(-200px, -100px);

        }


        to {

            transform: translate(200px, 100px);

        }

    }



    /* Container */
    .container {

        position: relative;

        width: 450px;

        padding: 40px;


        background: rgba(15, 23, 42, 0.65);

        backdrop-filter: blur(15px);


        border-radius: 20px;


        border: 1px solid rgba(59,130,246,0.25);


        box-shadow: 0 0 35px rgba(37,99,235,0.25);


        animation: entrada 1s ease;

    }



    @keyframes entrada {

        from {

            opacity: 0;

            transform: translateY(-50px);

        }


        to {

            opacity: 1;

            transform: translateY(0);

        }

    }



    /* Voltar */
    .voltar {

        display: inline-block;

        color: #60a5fa;

        text-decoration: none;

        font-size: 17px;

        font-weight: bold;

        margin-bottom: 20px;

        transition: .3s;

    }


    .voltar:hover {

        color: white;

        transform: translateX(-5px);

    }



    /* Título */
    h1 {

        text-align: center;


        font-size: 36px;


        color: #93c5fd;


        margin-bottom: 30px;


        text-shadow: 0 0 15px #2563eb;

    }



    /* Formulário */
    .formulario {

        display: flex;

        flex-direction: column;

        gap: 20px;

    }



    .form-group {

        display: flex;

        flex-direction: column;

    }



    /* Labels */
    label {

        color: #bfdbfe;

        font-size: 16px;

        font-weight: bold;

        margin-bottom: 8px;

    }



    /* Campos */
    input,
    select {

        padding: 14px;


        border: 1px solid rgba(96,165,250,0.2);


        outline: none;


        border-radius: 12px;


        background: rgba(30,41,59,0.8);


        color: white;


        font-size: 16px;


        transition: .3s;

    }



    input::placeholder {

        color: #94a3b8;

    }



    /* Foco */
    input:focus,
    select:focus {

        border-color: #3b82f6;


        box-shadow: 0 0 20px rgba(59,130,246,0.5);

    }



    /* Opções */
    select option {

        background: #0b1f3a;

        color: white;

    }



    /* Botão */
    .btn-salvar {


        margin-top: 10px;


        padding: 14px;


        border: none;


        border-radius: 12px;


        cursor: pointer;



        background: linear-gradient(90deg, #1d4ed8, #2563eb);



        color: white;


        font-size: 17px;


        font-weight: bold;



        transition: .3s;



        box-shadow: 0 5px 20px rgba(37,99,235,0.4);

    }



    .btn-salvar:hover {


        transform: scale(1.08);


        box-shadow: 0 0 30px rgba(59,130,246,0.8);

    }



    /* Ícone */
    .btn-salvar::before {

        content: "🎮 ";

    }



    /* Responsividade */
    @media(max-width:500px) {


        .container {

            width: 90%;

            padding: 30px 20px;

        }


        h1 {

            font-size: 28px;

        }

    }

</style>
<body>
    <div class="container">

        <a href="../../index.php" class="voltar">← Voltar</a>

        <h1>Cadastro de Jogos</h1>
        <form action="../controller/cadastrar.php" method="POST" class="formulario">

            <div class="form-group">
                <label for="titulo">titulo</label>
                <input type="text" name="titulo" id="titulo" required>
            </div>

            <div class="form-group">
                <label for="plataforma">Plataforma</label>
                <select name="plataforma" id="plataforma" required>
                    <option value="pc">pc</option>
                    <option value="xbox">xbox</option>
                    <option value="nintendo">nintendo</option>
                    <option value="playstation">playstation</option>
                    <option value="outro">outro</option>
                </select>
            </div>

            <div class="form-group">
                <label for="copias_disponiveis">copias disponiveis</label>
                <input type="text" name="copias_disponiveis" id="copias_disponiveis">
            </div>

            <button type="submit" class="btn-salvar">
                Salvar 
            </button>

        </form>

        

    </div>
</body>
</html>