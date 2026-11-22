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

        $this->render('produtos_view', [
            'nome'    => $_SESSION['usuario_nome'],
            'produtos'  => $produtos,
            'erros'   => $erros,
            'sucesso' => $sucesso,
            'dados'   => $dados,
            'quantidade' => count($produtos)
        ]);
    }
}