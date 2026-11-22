<?php
// Recebe do controller: $editando, $id, $campos, $erros
require __DIR__ . '/admin_header.php';

$acao   = $editando ? 'admin_atualizar' : 'admin_salvar';
$titulo = $editando ? 'EDITAR PRODUTO' : 'CADASTRAR PRODUTO';
$botao  = $editando ? 'SALVAR' : 'CADASTRAR';
?>

<main class="admin-conteudo">
    <section class="painel-form">
        <h2><?= $titulo ?></h2>

        <?php foreach ($erros as $erro): ?>
            <div class="aviso aviso-erro"><?= $e($erro) ?></div>
        <?php endforeach; ?>

        <form method="POST" action="index.php?acao=<?= $acao ?>">
            <?php if ($editando): ?>
                <input type="hidden" name="id" value="<?= (int) $id ?>">
            <?php endif; ?>

            <div class="campos">
                <div class="campo">
                    <label for="nome">Nome:</label>
                    <input type="text" id="nome" name="nome" maxlength="100" required value="<?= $e($campos['nome']) ?>">
                </div>
                <div class="campo">
                    <label for="categoria">Categoria</label>
                    <input type="text" id="categoria" name="categoria" maxlength="100" required value="<?= $e($campos['categoria']) ?>">
                </div>
                <div class="campo">
                    <label for="valor">Preço</label>
                    <input type="number" id="valor" name="valor" step="0.01" min="0" required value="<?= $e($campos['valor']) ?>">
                </div>
                <div class="campo">
                    <label for="descricao">Descrição</label>
                    <input type="text" id="descricao" name="descricao" maxlength="100" required value="<?= $e($campos['descricao']) ?>">
                </div>
                <div class="campo">
                    <label for="estoque">Estoque</label>
                    <input type="number" id="estoque" name="estoque" step="1" min="0" required value="<?= $e($campos['estoque']) ?>">
                </div>
                <div class="campo">
                    <label for="imagem">Imagem</label>
                    <input type="text" id="imagem" name="imagem" maxlength="100" placeholder="img/produto.jpg" required value="<?= $e($campos['imagem']) ?>">
                </div>
            </div>

            <div class="acoes">
                <button type="submit" class="btn-principal"><?= $botao ?></button>
                <a class="voltar" href="index.php?acao=admin_produtos">Voltar</a>
            </div>
        </form>
    </section>
</main>

