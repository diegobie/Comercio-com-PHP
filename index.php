<?php
session_start();
require_once __DIR__ . '/config/conexao.php';

spl_autoload_register(function (string $classe): void {
    foreach (['model', 'controller'] as $pasta) {
        $arquivo = __DIR__ . "/$pasta/$classe.php";
        if (file_exists($arquivo)) {
            require $arquivo;
            return;
        }
    }
});

function paginaNaoEncontrada(): void
{
    http_response_code(404);
    echo "<h1>404</h1>";
    echo "<p>Not found in the system.</p>";
    echo "<h1>404</h1>";
    echo "<p>The new era</p>";
}

$rotas = [
    'listar'       => [ProdutosController::class, 'listar'],
    'filtrar'      => [ProdutosController::class, 'filtrar'],
    'detalhes'     => [ProdutosController::class, 'detalhes'],
    'minhas_solicitacoes'  => [SolicitacaoController::class, 'listar'],
    'criar_solicitacao'    => [SolicitacaoController::class, 'criar'],
    'cancelar_solicitacao' => [SolicitacaoController::class, 'cancelar'],
    'login'      => [AuthController::class, 'login'],
    'cadastro'   => [AuthController::class, 'cadastro'],
    'registrar'  => [AuthController::class, 'registrar'],
    'autenticar' => [AuthController::class, 'autenticar'],
    'sair'       => [AuthController::class, 'logout'],
    'admin_produtos'  => [AdminProdutosController::class, 'listar'],
    'admin_novo'      => [AdminProdutosController::class, 'novo'],
    'admin_salvar'    => [AdminProdutosController::class, 'salvar'],
    'admin_editar'    => [AdminProdutosController::class, 'editar'],
    'admin_atualizar' => [AdminProdutosController::class, 'atualizar'],
    'admin_excluir'   => [AdminProdutosController::class, 'excluir'],
];

$acao = $_GET['acao'] ?? 'listar';

if (!isset($rotas[$acao])) {
    paginaNaoEncontrada();
    exit;
}

[$classe, $metodo] = $rotas[$acao];   // separa o par em duas variáveis
$controller = new $classe($pdo);      // cria SÓ o controller desta rota
$controller->$metodo();               // chama o método da rota