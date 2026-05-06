<?php
$nome = $_POST['nome'];
$produto = $_POST['produto'];
$valor = $_POST['valor'];
$quantidade = $_POST['quantidade'];

$total = $valor * $quantidade;

// Define o fuso horário para o Brasil
date_default_timezone_set('America/Sao_Paulo');
$data = date("d/m/Y");
$horario = date("H:i:s");
$data = $data . " ás " . $horario; 

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<?php require('header.php');
?>

<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="card shadow mb-5 mt-5">
            
            <div class="card-header text-white text-center">
                <h4>Pedido Confirmado!</h4>
            </div>

            <div class="card-body">

                <p>Olá, <strong><?= htmlspecialchars($nome) ?></strong>!</p>
                <p>Resumo do pedido gerado em <?= $data ?></p>

                <hr>

                <p><strong>Item:</strong> <?= $produto ?></p>
                <p><strong>Valor Unitário:</strong> R$ <?= number_format($valor, 2, ',', '.') ?></p>
                <p><strong>Quantidade:</strong> x<?= $quantidade ?></p>

                <hr>

                <h3 class="text-end valor">
                    Total: R$ <?= number_format($total, 2, ',', '.') ?>
                </h3>


                <div class="text-center">
                    <a href="index.php" class="btn-custom">
                        Voltar ao início
                    </a>
            
                </div>

            </div>
        </div>
    </div>
</body>
<?php require('footer.php'); ?>



</html>