<?php
class SolicitacaoController
{
    private SolicitacaoModel $solicitacaoModel;

    public function __construct(PDO $pdo)
    {
        $this->solicitacaoModel = new SolicitacaoModel($pdo);
    }

    // Verifica se existe um usuário autenticado.
    private function exigirLogin(): void
    {
        if (($_SESSION['usuario_logado'] ?? false) !== true) {
            header("Location: index.php?acao=login");
            exit;
        }
    }

    // Exibe o formulário e as solicitações do cliente logado.
    public function listar(): void
    {
        $this->exigirLogin();

        $erro = $_SESSION['erro_solicitacao'] ?? '';
        $sucesso = $_SESSION['sucesso_solicitacao'] ?? '';
        unset($_SESSION['erro_solicitacao'], $_SESSION['sucesso_solicitacao']);

        $itens = [];
        $solicitacoes = [];

        try {
            $itens = $this->solicitacaoModel->listarItensDisponiveis();
            $solicitacoes = $this->solicitacaoModel->listarPorUsuario((int) $_SESSION['usuario_id']);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erro = 'Não foi possível carregar as solicitações.';
        }

        $nome = $_SESSION['usuario_nome'] ?? '';
        require __DIR__ . '/../view/solicitacoes_view.php';
    }

    // Recebe o formulário e solicita ao Model o registro no banco.
    public function criar(): void
    {
        $this->exigirLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?acao=minhas_solicitacoes");
            exit;
        }

        $item_id = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
        $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);

        // Quando o pedido vem da tela de detalhes, voltamos para ela com a mensagem.
        $veioDosDetalhes = ($_POST['origem'] ?? '') === 'detalhes' && $item_id;
        $destino = $veioDosDetalhes
            ? "index.php?acao=detalhes&id_produto=" . (int) $item_id
            : "index.php?acao=minhas_solicitacoes";

        if (!$item_id || !$quantidade || $quantidade < 1) {
            $_SESSION['erro_solicitacao'] = 'Selecione um produto e informe uma quantidade válida.';
            $_SESSION['erros_produtos'] = [$_SESSION['erro_solicitacao']];
            header("Location: " . $destino);
            exit;
        }

        try {
            $resultado = $this->solicitacaoModel->criarSolicitacao(
                (int) $_SESSION['usuario_id'],
                (int) $item_id,
                (int) $quantidade
            );

            if ($resultado['sucesso']) {
                $_SESSION['sucesso_solicitacao'] = $resultado['mensagem'];
                $_SESSION['sucesso_produtos'] = 'Produto adicionado ao carrinho com sucesso!';
            } else {
                $_SESSION['erro_solicitacao'] = $resultado['mensagem'];
                $_SESSION['erros_produtos'] = [$resultado['mensagem']];
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['erro_solicitacao'] = 'Não foi possível registrar a solicitação.';
            $_SESSION['erros_produtos'] = [$_SESSION['erro_solicitacao']];
        }

        // As mensagens ficam só na sessão da tela que vai exibi-las.
        if ($veioDosDetalhes) {
            unset($_SESSION['sucesso_solicitacao'], $_SESSION['erro_solicitacao']);
        } else {
            unset($_SESSION['sucesso_produtos'], $_SESSION['erros_produtos']);
        }

        header("Location: " . $destino);
        exit;
    }

    // O Model também verifica o usuario_id, impedindo cancelamento de terceiros.
    public function cancelar(): void
    {
        $this->exigirLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?acao=minhas_solicitacoes");
            exit;
        }

        $solicitacao_id = filter_input(INPUT_POST, 'solicitacao_id', FILTER_VALIDATE_INT);

        if (!$solicitacao_id) {
            $_SESSION['erro_solicitacao'] = 'Solicitação inválida.';
        } else {
            try {
                $cancelada = $this->solicitacaoModel->cancelarSolicitacao(
                    (int) $_SESSION['usuario_id'],
                    (int) $solicitacao_id
                );

                if ($cancelada) {
                    $_SESSION['sucesso_solicitacao'] = 'Solicitação cancelada com sucesso.';
                } else {
                    $_SESSION['erro_solicitacao'] = 'Não foi possível cancelar. Verifique se ela existe e está pendente.';
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $_SESSION['erro_solicitacao'] = 'Ocorreu um erro ao cancelar a solicitação.';
            }
        }

        header("Location: index.php?acao=minhas_solicitacoes");
        exit;
    }
}
