<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
        <link rel="stylesheet" href="css/style.css">
        <title>Loja de Roupas</title>
    </head>

    <body>
        <nav class="navbar" style="background-color: #f06292;">
            <div class="container d-flex align-items-center py-2">

                <div>
                    <a class="text-decoration-none text-dark" href="index.php">
                        <strong>
                            <h2 class="fw-bold">DILUSO</h2>
                        </strong> 
                    </a>
                </div>
                
                <form method="GET" action="index.php" class="d-flex">
                    <input type="hidden" name="acao" value="filtrar">
                    <input class="form-control me-2" type="search" name="categoria" placeholder="Digite categoria" style="width: 300px;">
                    <button class="btn btn btn-outline-light" type="submit"> 
                        <img src="img/lupa-de-detetive.png">
                    </button>
                </form>

                <div class="d-flex align-items-center gap-3">
                    <?php if (($_SESSION['usuario_perfil'] ?? '') === 'admin'): ?>
                        <a href="index.php?acao=admin_produtos" class="btn btn-sm btn-light">Painel admin</a>
                    <?php endif; ?>
                    <img src="img/do-utilizador.png">
                    <a href="index.php?acao=minhas_solicitacoes" title="Minhas solicitações" aria-label="Minhas solicitações">
                        <img src="img/carrinho-de-compras.png" alt="Carrinho">
                    </a>
                </div>

            </div>
            
        </nav>