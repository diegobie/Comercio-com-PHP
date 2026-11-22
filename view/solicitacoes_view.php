<?php
// Esta view recebe: $nome, $itens, $solicitacoes, $erro e $sucesso.
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas solicitações | DILUSO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
    <nav class="navbar mb-4" style="background-color: #f06292;">
        <div class="container">
            <a class="text-decoration-none text-dark" href="index.php">
                <h2 class="fw-bold mb-0">DILUSO</h2>
            </a>
            <span>Olá, <?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>!</span>
        </div>
    </nav>

    <main class="container mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3">Minhas solicitações</h1>
            <a href="index.php?acao=sair" class="btn btn-outline-dark">Sair</a>
        </div>

        <?php if ($erro !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($sucesso !== ''): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>



        <section>
            <h2 class="h4 mb-3">Histórico de solicitações</h2>

            <?php if (empty($solicitacoes)): ?>
                <div class="alert alert-secondary">Você ainda não realizou nenhuma solicitação.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle bg-white">
                        <thead class="table-light">
                            <tr>
                                <th>Produto</th>
                                <th>Quantidade</th>
                                <th>Valor unitário</th>
                                <th>Total</th>
                                <th>Data</th>
                                <th>Status</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($solicitacoes as $solicitacao): ?>
                                <tr>
                                    <td><?= htmlspecialchars($solicitacao['item_nome'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= (int) $solicitacao['quantidade'] ?></td>
                                    <td>R$ <?= number_format((float) $solicitacao['valor_unitario'], 2, ',', '.') ?></td>
                                    <td>R$ <?= number_format((float) $solicitacao['valor_total'], 2, ',', '.') ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($solicitacao['data_solicitacao'])) ?></td>
                                    <td>
                                        <?php if ($solicitacao['status'] === 'pendente'): ?>
                                            <span class="badge text-bg-warning">Pendente</span>
                                        <?php else: ?>
                                            <span class="badge text-bg-secondary">Cancelada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($solicitacao['status'] === 'pendente'): ?>
                                            <form action="index.php?acao=cancelar_solicitacao" method="POST"
                                                  onsubmit="return confirm('Deseja cancelar esta solicitação?');">
                                                <input type="hidden" name="solicitacao_id"
                                                       value="<?= (int) $solicitacao['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    Cancelar
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>

</body>
</html>
