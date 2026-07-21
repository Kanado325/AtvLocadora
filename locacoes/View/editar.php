<?php
    session_start();
    require_once "../../conexao.php";
    $sqlClientes = "SELECT * FROM clientes";
    $resultClientes = $con->query($sqlClientes);

    $sqlJogos = "SELECT * FROM jogos";
    $resultjogos = $con->query($sqlJogos);

    if(isset($_GET['id_locacao'])) {
        $id_locacao = $_GET['id_locacao'];
    }
    ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Locação</title>
</head>

<?php

if (isset($_SESSION['erro'])) {
    echo '<div class="alerta-erro">' . $_SESSION['erro'] . '</div>';
    unset($_SESSION['erro']);
}
?>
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

        padding: 20px;

        background: linear-gradient(135deg, #021c14, #064e3b, #052e24);

        overflow-y: auto;
        
    }



    /* Brilho */
    body::before {

        content: "";

        position: absolute;

        width: 450px;

        height: 500px;

        background: #4dcc8e;

        border-radius: 50%;

        filter: blur(160px);

        opacity: .25;

        animation: movimento 7s infinite alternate;

    }


    @keyframes movimento {

        from {
            transform: translate(-200px,-100px);
        }

        to {
            transform: translate(200px,100px);
        }

    }



    /* Container */
    .container {

        position: relative;

        width: 450px;

        padding: 40px;


        background: rgba(2,28,20,.75);


        backdrop-filter: blur(15px);


        border-radius: 20px;


        border: 1px solid rgba(77,204,142,.25);


        box-shadow:
        0 0 35px rgba(77,204,142,.25);


        animation: entrada .8s ease;

    }



    @keyframes entrada {

        from {

            opacity: 0;

            transform: translateY(-40px);

        }

        to {

            opacity: 1;

            transform: translateY(0);

        }

    }



    /* Voltar */
    .voltar {

        display: inline-block;

        margin-bottom: 20px;


        color: #4dcc8e;


        text-decoration: none;


        font-size: 17px;


        font-weight: bold;


        transition: .3s;

    }


    .voltar:hover {

        color:white;

        transform:translateX(-5px);

    }



    /* Título */
    h1 {

        text-align:center;


        color:#4dcc8e;


        font-size:36px;


        margin-bottom:30px;


        text-shadow:
        0 0 15px #4dcc8e;

    }



    /* Form */
    .formulario {

        display:flex;

        flex-direction:column;

        gap:18px;

    }



    .form-group {

        display:flex;

        flex-direction:column;

    }



    /* Labels */
    label {

        color:#bbf7d0;


        font-size:16px;


        font-weight:bold;


        margin-bottom:8px;

    }



    /* Campos */
    input,
    select {


        width:100%;


        padding:14px;


        border-radius:12px;


        border:1px solid rgba(77,204,142,.25);


        outline:none;


        background:#0b2f25;


        color:white;


        font-size:16px;


        transition:.3s;

    }



    input:focus,
    select:focus {


        border-color:#4dcc8e;


        box-shadow:
        0 0 18px rgba(77,204,142,.5);

    }



    /* Opções */
    select option {

        background:#064e3b;

        color:white;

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
        linear-gradient(90deg,#059669,#4dcc8e);



        color:white;


        font-size:17px;


        font-weight:bold;


        transition:.3s;



        box-shadow:
        0 5px 20px rgba(77,204,142,.35);

    }



    .btn-salvar:hover {


        transform:scale(1.06);


        box-shadow:
        0 0 30px #4dcc8e;

    }



    .btn-salvar::before {

        content:"🎮 ";

    }



    /* Mensagem de erro */
    .alerta-erro {

        position:fixed;


        top:20px;


        left:50%;


        transform:translateX(-50%);


        z-index:10;


        padding:15px 25px;


        background:#991b1b;


        border-radius:10px;


        color:white;


        font-weight:bold;


        box-shadow:0 0 20px rgba(255,0,0,.4);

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

        <a href="../view/listar.php" class="voltar">← Voltar</a>

        <h1>Editar Locação</h1>

        <form action="../controller/editar.php" method="POST" class="formulario">

            <div class="form-group">
                <label for="id_cliente">Cliente</label>
                <select name="id_cliente" id="id_cliente">
                    <?php while($rowCliente = $resultClientes->fetch_assoc()): ?>
                        <option value="<?= urlencode($rowCliente['id_cliente']) ?>">
                            <?= htmlspecialchars($rowCliente['nome'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <br>

            <div class="form-group">
                <label for="id_jogo">jogo</label>
                <select name="id_jogo" id="id_jogo">
                    <?php while ($rowjogo = $resultjogos->fetch_assoc()): ?>

                         <?php if ($rowjogo['copias_disponiveis'] <= 0): ?>
                        <option value="<?= urlencode($rowjogo['id_jogo']) ?>" disabled>
                        <?= htmlspecialchars($rowjogo['titulo'], ENT_QUOTES, 'UTF-8') ?> (Copias esgotadas)
                         </option>
                        <?php else: ?>
                         <option value="<?= urlencode($rowjogo['id_jogo']) ?>">
                        <?= htmlspecialchars($rowjogo['titulo'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                        <?php endif; ?>

                    <?php endwhile; ?>
                </select>
            </div>
            <br>

            <div class="form-group">
                <label for="data_locacao">Data de Locação</label>
                <input type="date" name="data_locacao" id="data_locacao" required>
            </div>

            <div class="form-group">
                <label for="data_devolucao">Data de Devolução</label>
                <input type="date" name="data_devolucao" id="data_devolucao" required>
            </div>

            <div class="form-group">
                <label for="devolvido">Já foi Devolvido?</label>
                <select name="devolvido" id="devolvido">
                    <option value="1">Sim</option>
                    <option value="0">Não</option>
                </select>
            </div>

            <input type="hidden" name="id_locacao" value="<?= $id_locacao; ?>">
                <br>

            <button type="submit" class="btn-salvar">
                Salvar Locação
            </button>

        </form>

    </div>
</body>
</html>