
<?php
// Recebe do controller: $erro
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Minhas Leituras</title>

    <style>
       
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    background-color: white;
    font-family: Arial, sans-serif;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    width: 90%;
    max-width: 900px;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 15px;
}

.titulo {
    font-weight: 900;
    font-size: 32px;
    color: black;
    margin-bottom: 10px;
}

.painel {
    background-color: #f05b96;
    width: 100%;
    min-height: 440px;
    border-radius: 22px;
    padding: 20px 30px 30px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.painel h2 {
    color: white;
    font-size: 32px;
    font-weight: 900;
    margin-bottom: 25px;
}

form {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.campo {
    width: 350px;
    max-width: 100%;
    display: flex;
    flex-direction: column;
    margin-bottom: 22px;
}

.campo label {
    color: white;
    font-size: 20px;
    text-align: center;
    margin-bottom: 8px;
}

.campo input {
    height: 50px;
    width: 100%;
    border: none;
    outline: none;
    border-radius: 25px;
    background-color: #e5e5e5;
    padding: 0 18px;
    color: #f05b96;
    font-size: 18px;
}

.campo input::placeholder {
    color: #f08bb2;
}

button {
    width: 350px;
    max-width: 100%;
    height: 75px;
    border: none;
    border-radius: 22px;
    background-color: #f39cba;
    color: black;
    font-size: 28px;
    font-weight: 900;
    cursor: pointer;
    margin-top: 10px;
}

button:hover {
    background-color: #f7b0c9;
}

.cadastro {
    margin-top: 12px;
    font-size: 16px;
    color: black;
}

.cadastro a {
    color: #f05b96;
}

.erro {
    color: #b00020;
    background: white;
    border-radius: 8px;
    padding: 10px 15px;
    font-size: 16px;
    margin-bottom: 15px;
}

@media (max-width: 600px) {
    .container {
        width: 100%;
        padding: 15px;
    }

    .painel {
        min-height: 400px;
        padding: 20px;
    }

    .campo, button {
        width: 100%;
    }

    .titulo {
        font-size: 28px;
    }

    .painel h2 {
        font-size: 28px;
    }
}

    </style>
</head>

<body>

<div class="container">

    <h1 class="titulo">DILUSO</h1>

    <div class="painel">

        <h2>LOGIN</h2>

        <?php if ($erro !== ''): ?>
            <div class="erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="index.php?acao=autenticar" method="POST">

            <div class="campo">
                <label for="email">Digite seu E-mail:</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="email@email.com"
                    required
                >
            </div>

            <div class="campo">
                <label for="senha">Digite sua senha:</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="* * * * * * * *"
                    required
                >
            </div>

            <button type="submit">FAZER LOGIN</button>

        </form>

    </div>

    <p class="cadastro">
        fazer <a href="index.php?acao=cadastro">CADASTRO</a>
    </p>

</div>

</body>
</html>
