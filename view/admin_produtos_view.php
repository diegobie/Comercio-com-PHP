<?php
// Recebe do controller: $produtos, $erros, $sucesso
require __DIR__ . '/admin_header.php';
?>

<main class="admin-conteudo">
    <h2 class="admin-subtitulo">Meus produtos</h2>

    <?php if ($sucesso !== ''): ?>
        <div class="aviso aviso-ok"><?= $e($sucesso) ?></div>
    <?php endif; ?>
    <?php foreach ($erros as $erro): ?>
        <div class="aviso aviso-erro"><?= $e($erro) ?></div>
    <?php endforeach; ?>

    <div class="grade">

        <a class="tile tile-novo" href="index.php?acao=admin_novo" aria-label="Cadastrar novo produto">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10.5" fill="none" stroke="currentColor" stroke-width="1.2"/><path d="M12 6v12M6 12h12" stroke="currentColor" stroke-width="3.2" stroke-linecap="butt"/></svg>
            <span>novo</span>
        </a>

        <?php foreach ($produtos as $produto): ?>
            <div class="tile tile-produto <?= (int) $produto['estoque'] === 0 ? 'esgotado' : '' ?>">

                <a class="tile-foto" href="index.php?acao=admin_editar&amp;id_produto=<?= (int) $produto['id'] ?>"
                   title="<?= $e($produto['nome']) ?> — estoque: <?= (int) $produto['estoque'] ?>">
                    <img src="<?= $e($produto['imagem']) ?>" alt="<?= $e($produto['nome']) ?>">
                </a>

                <form class="form-excluir" method="POST" action="index.php?acao=admin_excluir"
                      onsubmit="return confirm('Excluir &quot;<?= $e(addslashes($produto['nome'])) ?>&quot;?');">
                    <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
                    <button type="submit" class="btn-excluir" title="Excluir" aria-label="Excluir <?= $e($produto['nome']) ?>">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4l16 16M20 4L4 20" stroke="currentColor" stroke-width="5" stroke-linecap="butt"/></svg>
                    </button>
                </form>

                <a class="btn-editar" href="index.php?acao=admin_editar&amp;id_produto=<?= (int) $produto['id'] ?>" title="Editar" aria-label="Editar <?= $e($produto['nome']) ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21l1.2-5L16 4.2a2 2 0 012.8 0l1 1a2 2 0 010 2.8L8 19.8 3 21z" fill="currentColor"/></svg>
                </a>

            </div>
        <?php endforeach; ?>

    </div>
</main>


