
<?= include('dados.php'), 
    require('header.php')?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <img src="<?=$produto['imagem']; ?>" class="img-fluid rounded" alt="<?php echo $produto['nome']; ?>" >
        </div>

        <div class="col-md-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Voltar</a></li>
                    <li class="breadcrumb-item active"><?=htmlspecialchars($produto['nome']); ?></li>
                </ol>
            </nav>

            <h1><?=$produto['nome']; ?></h1>
            <h3 class="text-success">R$ <?=number_format($produto['valor'], 2, ',', '.'); ?></h3>
            <p class="mt-4"><?= htmlspecialchars($produto['descricao']) ; ?></p>
            
            <div class="container mt-5" style="max-width: 600px;">
                <div class="card shadow-sm p-4">
                    <h2>Comprar item:</h2>

                    <form action="confirmacao.php" method="post">

                    <!-- Campos ocultos para enviar os dados do produto -->
                        <input type="hidden" name="produto" value="<?= htmlspecialchars($produto['nome']) ?>">
                        <input type="hidden" name="valor" value="<?= $produto['valor'] ?>">

                        <div class="mb-3">
                            <label class="form-label" id="nome" name="nome">Nome completo:</label>
                            <input type="text" placeholder="Nome" id="nome" name="nome" required maxlength="80" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" id="quantidade" name="quantidade">Quantidade:</label>
                            <input type="number" id="quantidade" name="quantidade" required min="0" max="<?=$produto['disponibilidade']?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <a href="confirmacao.php"><button class="btn btn-primary btn-lg">Adicionar ao Carrinho</button></a>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
<?= require('footer.php') ?>
</html>