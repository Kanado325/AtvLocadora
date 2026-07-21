<?php
    require_once __DIR__ . "/../../conexao.php";
    $resultClientes = $con->query("SELECT * FROM clientes");
    if (!$resultClientes) {
        die("Erro na query de Cliente: " . $con->error);
    }

    $resultjogos = $con->query("SELECT * FROM jogos");
    if (!$resultjogos) {
        die("Erro na query de jogos: " . $con->error);
    }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Locação</title>
    
</head>


<?php
session_start();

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

        background: linear-gradient(135deg, #021c14, #064e3b, #052e24);

        color: white;
    }


    /* Brilho do fundo */
    body::before {
        content: "";

        position: fixed;

        width: 400px;
        height: 400px;

        background: #4dcc8e;

        border-radius: 50%;

        filter: blur(140px);

        opacity: 0.25;

        z-index: 0;

        animation: brilho 6s infinite alternate;
    }


    @keyframes brilho {

        from {
            transform: translate(-150px,-100px);
        }

        to {
            transform: translate(150px,100px);
        }

    }


    /* Container */
    .container {

        position: relative;
        z-index: 1;

        width: 450px;

        padding: 40px;


        background: rgba(2,28,20,0.75);

        backdrop-filter: blur(12px);


        border-radius: 20px;


        border: 1px solid rgba(77,204,142,0.25);


        box-shadow:
        0 0 25px rgba(77,204,142,0.25);


        animation: entrada .8s ease;

    }



    @keyframes entrada {

        from {

            opacity: 0;

            transform: translateY(-30px);

        }

        to {

            opacity: 1;

            transform: translateY(0);

        }

    }



    /* Voltar */
    .voltar {

        display: inline-block;

        margin-bottom: 25px;


        color: #4dcc8e;


        text-decoration: none;


        font-size: 17px;

        font-weight: bold;


        transition: .3s;

    }


    .voltar:hover {

        color:white;

        transform: translateX(-5px);

    }



    /* Título */
    h1 {

        text-align:center;


        color:#4dcc8e;


        font-size:35px;


        margin-bottom:30px;


        text-shadow:
        0 0 15px rgba(77,204,142,.8);

    }



    /* Formulário */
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



    /* Texto dos campos */
    label {

        color:#bbf7d0;

        font-size:16px;

        font-weight:bold;

        margin-bottom:8px;

    }



    /* Inputs e selects */
    input,
    select {

        width:100%;


        padding:13px;


        border:none;


        outline:none;


        border-radius:10px;


        background:#0b2f25;


        border:1px solid rgba(77,204,142,.25);


        color:white;


        font-size:16px;


        transition:.3s;

    }



    input:focus,
    select:focus {


        border-color:#4dcc8e;


        box-shadow:
        0 0 15px rgba(77,204,142,.5);

    }



    /* Opções do select */
    select option {

        background:#064e3b;

        color:white;

    }



    /* Botão */
    .btn-salvar {

        width:100%;


        margin-top:15px;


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

        transform:scale(1.05);


        box-shadow:
        0 0 25px #4dcc8e;

    }



    /* Ícone */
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


        background:#991b1b;


        color:white;


        padding:15px 25px;


        border-radius:10px;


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

        <a href="../../index.php" class="voltar">← Voltar</a>

        <h1>Reservar Locação</h1>
        <form action="../controller/cadastrar.php" method="POST" class="formulario">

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

                <br>

            <button type="submit" class="btn-salvar">
                Salvar Locação
            </button>

        </form>

    </div>
</body>
</html>