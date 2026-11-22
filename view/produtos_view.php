<?php require('header.php'); ?>

    <div class="container">

        <h2 class="text-center subtitulo mt-5 ">Categorias</h2>

        <!-- Array para 3/6 categorias -->
        <div class="row g-4">

                <div class="col-6 col-md-4 col-lg-2 text-center">

                    <form action="index.php" method="GET">

                        <input type="hidden" name="acao" value="listar">

                        <button type="submit" class="border-0 bg-transparent w-100 p-0">

                            <div class="card border-0 shadow-sm">
                                <div class="card-body">

                                    <img class="rounded-circle img-fluid mb-3"
                                        src="img/categorias.jpeg"
                                        alt="todos"
                                        width="120" height="120">

                                    <h6 class="text-dark">
                                        <strong>todos</strong>
                                    </h6>

                                </div>
                            </div>

                        </button>
                    </form>

                </div>

            <?php foreach ($categorias as $categoria) { ?>
                <div class="col-6 col-md-4 col-lg-2 text-center">

                    <form action="index.php" method="GET">

                        <input type="hidden" name="acao" value="filtrar">
                        <input type="hidden" name="categoria" value="<?= htmlspecialchars($categoria) ?>">

                        <button type="submit" class="border-0 bg-transparent w-100 p-0">

                            <div class="card border-0 shadow-sm">
                                <div class="card-body">

                                    <img class="rounded-circle img-fluid mb-3"
                                        src="img/categorias.jpeg"
                                        alt="<?= htmlspecialchars($categoria) ?>"
                                        width="120" height="120">

                                    <h6 class="text-dark">
                                        <strong><?= htmlspecialchars($categoria) ?></strong>
                                    </h6>

                                </div>
                            </div>

                        </button>
                    </form>

                </div>
            <?php } ?>

        </div>

        <!--Exibição dos produtos-->
        <h2 class="text-center subtitulo mt-5">Produtos</h2>

        <p class="text-muted"><?= $quantidade ?> produtos</p>

        <?php if ($quantidade == 0) { ?>

            <div class="d-flex justify-content-center mt-5">
                <div class="cartao-nao-achado border-0 shadow-sm text-center p-5 rounded-4">

                    <h4 class="fw-semibold mb-3">Categoria não encontrada</h4>

                    <p class="text-muted mb-4"> Não encontramos produtos para essa categoria no momento.</p>

                    <a href="index.php?categoria=tudo" class="btn-custom rounded-pill">
                        Ver todos os produtos
                    </a>

                </div>
            </div>

        <?php } else { ?>

            <div class="row g-4">

                <?php foreach ($produtos as $produto) { ?>

                    <div class="col-12 col-md-6 col-lg-3">

                        <div class="card h-100 text-center border-0
                            <?php if ($produto['estoque'] <= 0) { ?> 
                                opacity-50 
                            <?php } ?>"
                        >

                            <div class="card-body">

                                <a href="index.php?acao=detalhes&id_produto=<?= $produto['id'] ?>" class="text-decoration-none text-dark">

                                    <img
                                        class="img-produto-custom"
                                        src="<?= $produto['imagem'] ?>" alt="<?= $produto['nome'] ?>"
                                        width="200" height="268"
                                    >

                                    <h5><?= $produto['nome'] ?></h5>

                                    <h4 class="valor"> R$ <?= number_format($produto['valor'], 2, ',', '.') ?> </h4>

                                    <p>Estoque: <?= $produto['estoque'] ?></p>

                                </a>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            </div>

        <?php } ?>

    </div>

<?php require('footer.php'); ?>