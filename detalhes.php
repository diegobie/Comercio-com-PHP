<!-- vai ter o cabeçalho -->



<?= include('dados.php') ?>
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
                    <li class="breadcrumb-item active"><?=$produto['nome']; ?></li>
                </ol>
            </nav>

            <h1><?=$produto['nome']; ?></h1>
            <h3 class="text-success">R$ <?=number_format($produto['valor'], 2, ',', '.'); ?></h3>
            <p class="mt-4"><?=$produto['descricao']; ?></p>
            
    

            <button class="btn btn-primary btn-lg">Adicionar ao Carrinho</button>
        </div>
    </div>
</div>

</body>
</html>