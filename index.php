<!-- 
 Filtra por categoria → $_GET['categoria'] + array_filter() ok
 htmlspecialchars() em toda saída de dados externos
 number_format() para valores monetários ou numéricos
empty() para verificação de campos ok
require para cabeçalho e rodapé ok
Validação de dados com mensagens de erro específicas ok
Indicação visual de disponibilidade (badge Bootstrap)
Destaque visual (classe Bootstrap) em itens indisponíveis


O que dados.php deve conter:
    Qualquer array auxiliar necessário (ex: lista de categorias, de horários, de áreas)
    Nenhuma lógica de negócio, nenhum HTML, nenhuma saída
-->

<?php require('dados.php'); ?>

<?php
$categoriaEscolha = $_GET['categoria'] ?? 'tudo';

if (empty($_GET['categoria'])) {
    $categoriaEscolha = 'tudo';
}

if ($categoriaEscolha == 'tudo') {
    $produtosEncontrados = $itens;
} else {
    $produtosEncontrados = array_filter($itens, function ($item) use ($categoriaEscolha) {
        return $item['categoria'] == $categoriaEscolha;
    });
}


$quantProdutosAchados = count($produtosEncontrados);
?>


<?php require('header.php'); ?>


<body>

    <div class="container">

        <h2 class="text-center subtitulo mt-5 ">Categorias</h2>

        <!-- Array para 3/6 categorias -->
        <div class="row g-4">
            <?php foreach ($categorias as $categoria) { ?>

                <div class="col-6 col-md-4 col-lg-2 text-center">
                    <a href="index.php?categoria=<?= $categoria['id'] ?>" class="text-decoration-none text-dark">

                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <img
                                    class="rounded-circle img-fluid mb-3"
                                    src="img/teste1x1.jpeg"
                                    alt="<?= $categoria['nome']; ?>"
                                    width="120" height="120">
                                <h6><strong><?= $categoria['nome'] ?></strong></h6>
                            </div>
                        </div>

                    </a>
                </div>

            <?php } ?>
        </div>


        <!--Exibição dos produtos-->
        <h2 class="text-center subtitulo mt-5">Produtos</h2>

        <p class="text-muted"><?= $quantProdutosAchados ?> produtos</p>

        <?php if ($quantProdutosAchados == 0) { ?>

            <div class="d-flex justify-content-center mt-5">

                <div class="card border-0 shadow-sm text-center p-5 rounded-4"
                    style="
            max-width: 500px;
            background-color: #fff5f7;
        ">

                    <h4 class="fw-semibold mb-3">
                        Categoria não encontrada
                    </h4>

                    <p class="text-muted mb-4">
                        Não encontramos produtos para essa categoria no momento.
                    </p>

                    <a href="index.php?categoria=tudo" class="btn-custom rounded-pill">
                        Ver todos os produtos
                    </a>

                </div>

            </div>

        <?php } else { ?>
            <div class="row g-4">
                <?php foreach ($produtosEncontrados as $produto) { ?>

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
                                        width="200" height="268">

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
            </div>

        <?php } ?>

    </div>



</body>
<?php require('footer.php'); ?>

</html>