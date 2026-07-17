<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>locadora</title>
</head>
<body>
    <style>
/* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

/* Fundo azul escuro */
body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #0e1a52ff, #001547ff, #015186ff);
    color: white;
    overflow: hidden;
}

/* Luz animada no fundo */
body::before {
    content: "";
    position: absolute;
    width: 450px;
    height: 450px;
    background: #1e4fb9ff;
    border-radius: 50%;
    filter: blur(150px);
    opacity: 0.35;
    animation: movimento 6s infinite alternate;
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
    width: 420px;
    padding: 40px;
    background: rgba(255, 255, 255, 0.10);
    backdrop-filter: blur(15px);
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 0 30px rgba(0,0,0,0.6);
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

/* Título */
h1 {
    font-size: 42px;
    color: #60a5fa;
    margin-bottom: 10px;
    text-shadow: 0 0 15px #1948adff;
}

/* Subtítulo */
h3 {
    font-size: 18px;
    color: #c1ddffff;
    margin-bottom: 30px;
}

/* Menu */
.menu {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

/* Botões */
.menu a {
    text-decoration: none;
    color: white;
    background: linear-gradient(90deg, #0c2968ff, #1d4ed8);
    padding: 14px;
    border-radius: 12px;
    font-size: 17px;
    font-weight: bold;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
}

/* Hover */
.menu a:hover {
    transform: scale(1.08);
    background: linear-gradient(90deg, #3b82f6, #2563eb);
    box-shadow: 0 0 25px #3b82f6;
}

/* Ícone dos links */
.menu a::before {
    content: "🎮 ";
}

/* Responsividade */
@media(max-width:500px) {
    .container {
        width: 90%;
        padding: 30px 20px;
    }

    h1 {
        font-size: 32px;
    }

    h3 {
        font-size: 15px;
    }
}
</style>
    <div class="container">
        <h1>Central Games</h1>
        <h3>A melhor locadora mais proxima de você!</h3>

        <div class="menu">
            
                <a href="clientes/view/listar.php">Listar Clientes</a>
                <a href="clientes/view/cadastrar.php">Cadastrar Clientes</a>
                <br><br>

                <a href="jogos/view/listar.php">Listar Jogos</a>
                <a href="jogos/view/cadastrar.php">Cadastrar Jogos</a>
                <br><br>
            
                <a href="locacoes/view/listar.php">Listar locações</a>
                <a href="locacoes/view/cadastrar.php">Cadastrar locações</a>
            
        </div>
    </div>
</body>
</html>