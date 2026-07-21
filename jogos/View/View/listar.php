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
        $query = "SELECT * FROM jogos WHERE titulo LIKE ? or
                                            plataforma LIKE ? or
                                            copias_disponiveis LIKE ?";

        $stmt = $con->prepare($query);
        $stmt->bind_param("sss", $termo, $termo, $termo);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
    } else {
        $query = "SELECT * FROM jogos";
        $result = $con->query($query);
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Jogos</title>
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

        overflow-x: hidden;

    }


    /* Luz animada */
    body::before {

        content: "";

        position: absolute;

        width: 500px;

        height: 500px;


        background: #2563eb;


        border-radius: 50%;


        filter: blur(160px);


        opacity: 0.25;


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


        width: 90%;


        max-width: 1000px;


        padding: 40px;



        background: rgba(15,23,42,0.65);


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

        color:white;


        transform: translateX(-5px);

    }



    /* Título */
    h1 {

        text-align: center;


        font-size: 38px;


        color: #93c5fd;


        margin-bottom: 30px;


        text-shadow: 0 0 15px #2563eb;

    }



    /* Busca */
    .busca {

        margin-bottom: 25px;

    }



    .busca form {

        display: flex;

        gap: 10px;

    }



    .busca input {

        flex: 1;


        padding: 14px;


        border-radius: 12px;


        border: 1px solid rgba(96,165,250,0.2);


        outline: none;


        background: rgba(30,41,59,0.8);


        color: white;


        font-size: 16px;

    }



    .busca input::placeholder {

        color: #94a3b8;

    }



    .busca input:focus {

        border-color: #3b82f6;


        box-shadow: 0 0 20px rgba(59,130,246,0.5);

    }



    /* Botão buscar */
    .busca button {

        padding: 12px 20px;


        border: none;


        border-radius: 12px;


        cursor: pointer;



        background: linear-gradient(90deg,#1d4ed8,#2563eb);



        color:white;


        font-weight:bold;



        transition:.3s;

    }



    .busca button:hover {

        transform: scale(1.05);


        box-shadow: 0 0 25px #2563eb;

    }



    /* Limpar */
    .limpar {

        display:flex;


        align-items:center;


        color:#60a5fa;


        text-decoration:none;


        font-weight:bold;


        padding:0 10px;


        transition:.3s;

    }


    .limpar:hover {

        color:white;

    }



    /* Tabela */
    table {

        width:100%;


        border-collapse:collapse;


        overflow:hidden;


        border-radius:15px;

    }



    /* Cabeçalho */
    thead {

        background: rgba(37,99,235,0.35);

    }



    th {

        padding:15px;


        color:#dbeafe;


        font-size:16px;

    }



    /* Dados */
    td {

        padding:14px;


        text-align:center;


        color:#bfdbfe;


        border-bottom:1px solid rgba(96,165,250,0.15);

    }



    /* Linhas */
    tbody tr {

        transition:.3s;

    }



    tbody tr:hover {

        background:rgba(37,99,235,0.15);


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


        th, td {

            padding:8px;

        }


        h1 {

            font-size:28px;

        }

    }

</style>
<body>

    <div class="container">

        <a href="../../index.php" class="voltar">← Voltar</a>

        <h1>Lista de Jogos</h1>
        <div class="busca">
            <form action="" method="GET">
                <input
                    type="text"
                    name="busca"
                    placeholder="Buscar por Titulo, Plataforma ou copias disponiveis..."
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
                    <th>Titulo</th>
                    <th>Plataforma</th>
                    <th>Copias</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id_jogo'] ?></td>
                        <td><?= htmlspecialchars($row['titulo'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['plataforma'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($row['copias_disponiveis'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="editar.php?id_jogo=<?= $row['id_jogo'] ?>">✏️</a>
                            <a href="../controller/deletar.php?id_jogo=<?= $row['id_jogo'] ?>">🗑️</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</body>
</html>