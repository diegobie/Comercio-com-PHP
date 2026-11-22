<?php require('header.php')?>

<div class="container mt-5">
    <div class="row align-items-center"> <div class="col-md-6 mb-4">
            <img src="<?=$produto['imagem']; ?>" class="img-fluid img-produto-custom" alt="<?php echo $produto['nome']; ?>" >
        </div>

        <div class="col-md-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Voltar</a></li>
                    <li class="breadcrumb-item active"><?=htmlspecialchars($produto['nome']); ?></li>
                </ol>
            </nav>

            <?php if (!empty($sucesso)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?>
                    <a href="index.php?acao=minhas_solicitacoes" class="alert-link ms-1">Ver solicitações</a>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            <?php endif; ?>

            <?php foreach (($erros ?? []) as $erro): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                </div>
            <?php endforeach; ?>

            <h1 class="fw-bold"><?=htmlspecialchars($produto['nome']); ?></h1>
            <h3 class="valor">R$ <?=number_format($produto['valor'], 2, ',', '.'); ?></h3>
            <p class="mt-4 text-muted"><?= htmlspecialchars($produto['descricao']) ; ?></p>
            
            <div class="mt-5">
                <div class="card shadow p-4">
                    <h2 class="h4 mb-4">Finalizar Compra</h2>

                    <form action="index.php?acao=criar_solicitacao" method="post">
                        <input type="hidden" name="item_id" value="<?= (int) $produto['id'] ?>">
                        <input type="hidden" name="origem" value="detalhes">

                        <div class="mb-3">
                            <label class="form-label" for="quantidade_input">Quantidade:</label>
                            <input type="number" id="quantidade_input" name="quantidade" required min="1" max="<?=$produto['estoque']?>" class="form-control shadow-sm" <?php if($produto['estoque']==0):
                            ?>
                            disabled
                            <?php endif?>>
                        </div>
                        <div class="d-grid gap-2">
                            <?php if($produto['estoque']==0): ?>
                                <button type="submit" class="btn-custom" disabled>Produto esgotado :(</button>
                            <?php else: ?>
                                <button type="submit" class="btn-custom">Adicionar ao Carrinho</button>
                            <?php endif ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require('footer.php') ?>
