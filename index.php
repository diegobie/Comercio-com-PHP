<?php require('dados.php'); ?>

<?php

$categorias = [
    ['id' => 'tudo', 'nome' => "Todos", 'imagem' => "img/teste1x1.jpeg"],
    ['id' => 'blusas', 'nome' => "Blusas", 'imagem' => "img/teste1x1.jpeg"],
    ['id' => 'calças', 'nome' => "Calças", 'imagem' => "img/teste1x1.jpeg"],
    ['id' => 'vestidos', 'nome' => "Vestidos", 'imagem' => "img/teste1x1.jpeg"],
    ['id' => 'saias', 'nome' => "Saias", 'imagem' => "img/teste1x1.jpeg"],
    ['id' => 'bermudas', 'nome' => "Bermudas", 'imagem' => "img/teste1x1.jpeg"]
];

$categoriaEscolha = $_GET['categoria'] ?? 'tudo';

?>



<?php require('header.php'); ?>
<body>

    <div class="container" >

        <h2 class="text-center">Categorias</h2>
        <p class="text-center text-muted">subtitulo da categoria</p>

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

        
    </div> 
                
 <?php //require('footer.php'); ?>

</body>
</html>
