<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="style.css">
        <title>Loja de Roupas</title>
    </head>

    <body>
        <nav class="navbar" style="background-color: #f06292;">
            <div class="container d-flex align-items-center py-2">

                <div class="d-flex align-items-center gap-3">
                    <img src="img/do-utilizador.png" alt="">
                    <img src="img/carrinho-de-compras.png" alt="">
                </div>

                <div class="mx-auto">
                    <a class="text-decoration-none text-dark" href="index.php">
                        <strong>
                            <h2 class="fw-bold">DILUSO</h2>
                        </strong> 
                    </a>
                </div>
                
                <form method="$_GET" action="index.php" class="d-flex">
                    <input class="form-control me-2" type="search" name="categoria" placeholder="Digite categoria">
                    <button class="btn btn btn-outline-light" type="submit"> 
                        <img src="img/lupa-de-detetive.png" alt="">
                    </button>
                </form>
                <hr>

            </div>
            
        </nav>

    </body>
</html>