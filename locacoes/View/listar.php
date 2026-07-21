<?php
    require_once __DIR__ . "/../../conexao.php";
    session_start();

        if (isset($_GET['busca']) && trim($_GET['busca']) !== '') {
        $busca = trim($_GET['busca']);
        $termo = "%" . $busca . "%";

        $sql = "SELECT 
                    locacoes.id_locacao AS id_locacao,
                    locacoes.data_locacao AS data_locacao,
                    locacoes.data_devolucao AS data_devolucao,
                    locacoes.devolvido AS devolvido,
                    clientes.nome AS nome,
                    jogos.titulo AS titulo
                FROM locacoes
                INNER JOIN clientes ON locacoes.id_cliente = clientes.id_cliente
                INNER JOIN jogos ON locacoes.id_jogo = jogos.id_jogo
                WHERE locacoes.id_locacao LIKE ?
                OR locacoes.data_locacao LIKE ?
                OR locacoes.data_devolucao LIKE ?
                OR clientes.nome LIKE ?
                OR jogos.titulo LIKE ?";

        $stmt = $con->prepare($sql);
        
        $stmt->bind_param("sssss", $termo, $termo, $termo, $termo, $termo);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $sql = "SELECT 
                    locacoes.id_locacao AS id_locacao,
                    locacoes.data_locacao AS data_locacao,
                    locacoes.data_devolucao AS data_devolucao,
                    locacoes.devolvido AS devolvido,
                    clientes.nome AS nome,
                    jogos.titulo AS titulo
                FROM locacoes
                INNER JOIN clientes ON locacoes.id_cliente = clientes.id_cliente
                INNER JOIN jogos ON locacoes.id_jogo = jogos.id_jogo";
                
        $result = $con->query($sql);
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>locacões</title> 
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

        overflow-x: hidden;

    }



    /* Brilho */
    body::before {

        content: "";

        position: absolute;

        width: 500px;

        height: 500px;


        background: #4dcc8e;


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


        max-width: 1100px;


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


        color:#4dcc8e;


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


        font-size:38px;


        margin-bottom:30px;


        color:#4dcc8e;


        text-shadow:
        0 0 15px #4dcc8e;

    }



    /* Tabela */
    table {

        width:100%;


        border-collapse:collapse;


        overflow:hidden;


        border-radius:15px;


    }



    /* Cabeçalho */
    th {

        padding:15px;


        background:rgba(77,204,142,.25);


        color:#d1fae5;


        font-size:16px;

    }



    /* Linhas */
    td {

        padding:14px;


        text-align:center;


        color:#bbf7d0;


        border-bottom:
        1px solid rgba(77,204,142,.15);

    }



    /* Efeito nas linhas */
    tbody tr,
    table tr:not(:first-child) {

        transition:.3s;

    }


    table tr:hover {

        background:rgba(77,204,142,.12);

        transform:scale(1.01);

    }



    /* Status devolvido */
    .green {

        display:inline-block;


        padding:6px 15px;


        border-radius:20px;


        background:rgba(77,204,142,.2);


        color:#4dcc8e;


        font-weight:bold;


        box-shadow:
        0 0 10px rgba(77,204,142,.3);

    }



    .danger {

        display:inline-block;


        padding:6px 15px;


        border-radius:20px;


        background:rgba(239,68,68,.2);


        color:#f87171;


        font-weight:bold;


        box-shadow:
        0 0 10px rgba(239,68,68,.3);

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



    /* Responsividade */
    @media(max-width:800px) {


        .container {

            width:95%;

            padding:25px 15px;

            overflow-x:auto;

        }


        table {

            min-width:800px;

        }


        h1 {

            font-size:28px;

        }

    }

</style>
</head>
<body>

    <div class="container">
        <a href="../../index.php" class="voltar">← Voltar</a>
        <h1>Lista de locações</h1>
        <table>
            <tr>
                <th>id</th>
                <th>Cliente</th>
                <th>jogo</th>
                <th>Data de Locacao</th>
                <th>Data de Devolucão</th>
                <th>Devolvido</th>
                <th>Ações</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id_locacao'], ENT_QUOTES, 'UTF-8') ?></td>

                    <td><?= htmlspecialchars($row['nome'], ENT_QUOTES, 'UTF-8') ?></td>

                    <td><?= htmlspecialchars($row['titulo'], ENT_QUOTES, 'UTF-8') ?></td>

                    <td><?= date('d/m/Y', strtotime($row['data_locacao'])) ?></td>

                    <td><?= date('d/m/Y', strtotime($row['data_devolucao'])) ?></td>

                    <td>
                        <?php if($row['devolvido'] == '1'): ?>
                            <span class="green">Sim</span>
                        <?php else: ?>
                            <span class="danger">Não</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <a href="editar.php?id_locacao=<?= $row['id_locacao'] ?>">✏️</a>

                        <a href="../controller/deletar.php?id_locacao=<?= $row['id_locacao'] ?>">🗑️</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

</body>
</html>