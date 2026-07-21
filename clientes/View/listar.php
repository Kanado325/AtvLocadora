<?php
    require_once "../../conexao.php";

    if(isset($_GET['busca'])) {
        $busca = $_GET['busca'];
        $termo = "%".$busca."%";
        $ativoFiltro = null;

        if (strtolower($busca) === "ativo") {
            $ativoFiltro = 1;
        } elseif (strtolower($busca) === "inativo") {
            $ativoFiltro = 0;
        }
        $query = "SELECT * FROM clientes WHERE nome LIKE ? or
                                            email LIKE ? or
                                            telefone LIKE ?";

        $stmt = $con->prepare($query);
        $stmt->bind_param("sss", $termo, $termo, $termo);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
    } else {
        $query = "SELECT * FROM clientes";
        $result = $con->query($query);
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de cliente</title>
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


        background: linear-gradient(135deg, #21051b, #4a0b3b, #88176a);


        color: white;

        overflow-x: hidden;

    }



    /* Luz animada */
    body::before {

        content: "";

        position: absolute;

        width: 500px;

        height: 500px;


        background: #f383d7;


        border-radius: 50%;


        filter: blur(170px);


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


        width: 95%;


        max-width: 1000px;


        padding: 40px;


        background: rgba(45,5,35,.75);


        backdrop-filter: blur(15px);


        border-radius: 20px;


        border: 1px solid rgba(243,131,215,.25);


        box-shadow:
        0 0 35px rgba(243,131,215,.25);


        animation: entrada .8s ease;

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


        color:#f383d7;


        text-decoration:none;


        font-size:17px;


        font-weight:bold;


        margin-bottom:20px;


        transition:.3s;

    }



    .voltar:hover {

        color:white;


        transform:translateX(-5px);

    }



    /* Título */
    h1 {

        text-align:center;


        font-size:38px;


        color:#f383d7;


        margin-bottom:30px;


        text-shadow:
        0 0 15px #f383d7;

    }



    /* Área de busca */
    .busca {

        margin-bottom:25px;

    }



    .busca form {

        display:flex;

        gap:10px;

    }



    /* Input */
    .busca input {

        flex:1;


        padding:14px;


        border-radius:12px;


        border:1px solid rgba(243,131,215,.25);


        outline:none;


        background:rgba(255,255,255,.08);


        color:white;


        font-size:16px;

    }



    .busca input::placeholder {

        color:#e9a8d8;

    }



    .busca input:focus {

        box-shadow:
        0 0 20px rgba(243,131,215,.5);


        border-color:#f383d7;

    }



    /* Botão buscar */
    .busca button {

        padding:12px 20px;


        border:none;


        border-radius:12px;


        cursor:pointer;


        background:
        linear-gradient(90deg,#88176a,#f383d7);


        color:white;


        font-weight:bold;


        transition:.3s;

    }



    .busca button:hover {

        transform:scale(1.05);


        box-shadow:
        0 0 25px #f383d7;

    }



    /* Limpar */
    .limpar {

        display:flex;


        align-items:center;


        color:#f383d7;


        text-decoration:none;


        font-weight:bold;


        transition:.3s;

    }



    .limpar:hover {

        color:white;

    }



    /* Tabela */
    table {

        width:100%;


        border-collapse:collapse;


        border-radius:15px;


        overflow:hidden;

    }



    /* Cabeçalho */
    th {

        padding:15px;


        background:
        rgba(243,131,215,.25);


        color:#ffe4f7;


        font-size:16px;

    }



    /* Conteúdo */
    td {

        padding:14px;


        text-align:center;


        color:#f8d7ef;


        border-bottom:
        1px solid rgba(243,131,215,.15);

    }



    /* Hover */
    tbody tr {

        transition:.3s;

    }



    tbody tr:hover {

        background:
        rgba(243,131,215,.12);


        transform:scale(1.01);

    }



    /* Ações */
    td a {

        text-decoration:none;


        font-size:22px;


        margin:0 5px;


        transition:.3s;

    }



    td a:hover {

        transform:scale(1.3);

    }



    /* Responsivo */
    @media(max-width:700px) {


        .container {

            width:95%;

            padding:25px 15px;

        }


        .busca form {

            flex-direction:column;

        }


        table {

            font-size:13px;

        }


        h1 {

            font-size:28px;

        }

    }

</style>
<body>

    <div class="container">

        <a href="../../index.php" class="voltar">← Voltar</a>

        <h1>Lista de Clientes</h1>
        <div class="busca">
            <form action="" method="GET">
                <input
                    type="text"
                    name="busca"
                    placeholder="Buscar por nome, e-mail ou telefone..."
                    value="<?= $_GET['busca'] ?? '' ?>"
                >

                <button type="submit">🔍 Buscar</button>

                <?php if(!empty($_GET['busca'])): ?>
                    <a href="listar.php" class="limpar">Limpar</a>
                <?php endif; ?>
            </form>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id_cliente'] ?></td>
                        <td><?= htmlspecialchars($row['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['telefone'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="editar.php?id_cliente=<?= $row['id_cliente'] ?>">✏️</a>
                            <a href="../controller/deletar.php?id_cliente=<?= $row['id_cliente'] ?>">🗑️</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</body>
</html>