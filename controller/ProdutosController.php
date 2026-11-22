<?php

class ProdutosController extends Controller{

    private ProdutosModel $produtosModel;

    public function __construct(PDO $pdo)
    {
        $this->produtosModel = new produtosModel($pdo);
    }


    public function listar(): void
    {
        $this->exigirLogin();

        $erros   = $_SESSION['erros_produtos']   ?? [];
        $sucesso = $_SESSION['sucesso_produtos'] ?? '';
        $dados   = $_SESSION['dados_livro']    ?? [];
        unset($_SESSION['erros_produtos'], $_SESSION['sucesso_produtos'], $_SESSION['dados_livro']);

        $produtos = [];
        try {
            $produtos = $this->produtosModel->listar();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erros[] = "Não foi possível carregar a lista de produtos.";
        }

        $categorias = [];
        $categorias = $this->produtosModel->getCategorias();

        $this->render('produtos_view', [
            'nome'    => $_SESSION['usuario_nome'],
            'produtos'  => $produtos,
            'erros'   => $erros,
            'sucesso' => $sucesso,
            'dados'   => $dados,
            'quantidade' => count($produtos),
            'categorias' =>  $categorias
        ]);
    }

    public function filtrar(): void
    {
        $this->exigirLogin();

        $erros   = $_SESSION['erros_produtos']   ?? [];
        $sucesso = $_SESSION['sucesso_produtos'] ?? '';
        $dados   = $_SESSION['dados_livro']    ?? [];
        unset($_SESSION['erros_produtos'], $_SESSION['sucesso_produtos'], $_SESSION['dados_livro']);

        $produtos = [];
        try {
            $categoriaBusca = trim($_GET['categoria'] ?? '');
            $produtos = $categoriaBusca === ''
                ? $this->produtosModel->listar()
                : $this->produtosModel->filtrar($categoriaBusca);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erros[] = "Não foi possível carregar a lista de produtos filtrados.";
        }

        $categorias = [];
        $categorias = $this->produtosModel->getCategorias();

        $this->render('produtos_view', [
            'nome'    => $_SESSION['usuario_nome'],
            'produtos'  => $produtos,
            'erros'   => $erros,
            'sucesso' => $sucesso,
            'dados'   => $dados,
            'quantidade' => count($produtos),
            'categorias' =>  $categorias
        ]);
    }

    public function detalhes(): void
{
    $this->exigirLogin();

    $erros   = $_SESSION['erros_produtos'] ?? [];
    $sucesso = $_SESSION['sucesso_produtos'] ?? '';
    $dados   = $_SESSION['dados_livro'] ?? [];

    unset(
        $_SESSION['erros_produtos'],
        $_SESSION['sucesso_produtos'],
        $_SESSION['dados_livro']
    );

    // Valida o ID recebido
    $id = filter_input(INPUT_GET, 'id_produto', FILTER_VALIDATE_INT);

    if ($id === false || $id === null || $id <= 0) {
        header("Location: index.php?acao=listar");
        exit;
    }

    try {
        // Busca utilizando o ID validado
        $produto = $this->produtosModel->getProduto($id);

        if (!$produto) {
            header("Location: index.php?acao=listar");
            exit;
        }

    } catch (PDOException $e) {
        error_log($e->getMessage());

        $erros[] = "Não foi possível carregar detalhes do produto.";
        $produto = [];
    }

    $this->render('detalhes_view', [
        'nome'    => $_SESSION['usuario_nome'],
        'produto' => $produto,
        'erros'   => $erros,
        'sucesso' => $sucesso,
        'dados'   => $dados
    ]);
}
}