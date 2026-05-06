<?php require('dados.php'); ?>

<?php

$categorias = [
    ['id' => 'tudo', 'nome' => "Todos", 'imagem' => "img/teste1x1.jpeg"],
    ['id' => 'blusas', 'nome' => "Blusas", 'imagem' => "img/teste1x1.jpeg"],
    ['id' => 'calças', 'nome' => "Calças", 'imagem' => "img/teste1x1.jpeg"],
    ['id' => 'vestidos', 'nome' => "Vestidos", 'imagem' => "img/teste1x1.jpeg"],
    ['id' => 'saias', 'nome' => "Saias", 'imagem' => "img/teste1x1.jpeg"],
    ['id' => 'shorts', 'nome' => "Shorts", 'imagem' => "img/teste1x1.jpeg"]
];

$categoriaEscolha = $_GET['categoria'] ?? 'tudo';

$cont = 0;
foreach ($itens as $produto) {
    if ($categoriaEscolha == 'tudo' || $categoriaEscolha == $produto['categoria']) {
        $cont = $cont + 1;
    }
}

?>

<?php require('header.php'); ?>

<body>

    <div class="container">

        <h2  class="text-center subtitulo mt-5 ">Categorias</h2>

        <!-- Array para 3/6 categorias -->
        <div class="row g-4">
            <?php foreach ($categorias as $categoria) { ?>

                <div class="col-6 col-md-4 col-lg-2 text-center">
                    <a href="index.php?categoria=<?= $categoria['id'] ?>" class="text-decoration-none text-dark">

                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <img 
                                    class="rounded-circle img-fluid mb-3"
                                    src="<?= $categoria['imagem']; ?>"
                                    alt="<?= $categoria['nome']; ?>"
                                    width="120" height="120"
                                >
                                <h6><strong><?= $categoria['nome'] ?></strong></h6>
                            </div>
                        </div>

                    </a>
                </div>

            <?php } ?>
        </div>


        <!--Exibição dos produtos--> 
        <h2 class="text-center subtitulo mt-5">Produtos</h2>
        <p class="text-muted"><?= $cont ?> produtos</p>

        <div class="row g-4">
            <?php foreach ($itens as $produto) { ?>

                <?php if ($categoriaEscolha == 'tudo' || $categoriaEscolha == $produto['categoria']) { ?>

                    <div class="col-12 col-md-6 col-lg-3">

                        <div class="card h-100 text-center border-0
                            <?php if ($produto['disponibilidade'] <= 0) { ?> 
                                opacity-50 
                            <?php } ?>
                        ">

                            <div class="card-body">

                                <a href="detalhes.php?id=<?= $produto['id'] ?>" class="text-decoration-none text-dark">
                                    
                                    <img 
                                        class="img-produto-custom"
                                        src="<?= $produto['imagem'] ?>"
                                        alt="img"
                                        width="200" height="268"
                                    >

                                    <h5><?= $produto['nome'] ?></h5>

                                    <h4 class="valor">
                                        R$ <?= number_format($produto['valor'], 2, ',', '.') ?>
                                    </h4>

                                    <p>Estoque: <?= $produto['disponibilidade'] ?></p>

                                </a>

                            </div>

                        </div>
                    </div>

                <?php } ?>

            <?php } ?>
        </div>

    </div>

    <?php require('footer.php'); ?>

</body>
</html>