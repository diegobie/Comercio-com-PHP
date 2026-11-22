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
    echo "Página não encontrada.";
}

$rotas = [
    'listar'     => [ProdutosController::class, 'listar'],
    'filtrar'     => [ProdutosController::class, 'filtrar'],
    'detalhes'     => [ProdutosController::class, 'detalhes'],
    'minhas_solicitacoes'  => [SolicitacaoController::class, 'listar'],
    'criar_solicitacao'    => [SolicitacaoController::class, 'criar'],
    'cancelar_solicitacao' => [SolicitacaoController::class, 'cancelar'],
    // 'adicionar'  => [ProdutosController::class, 'adicionar'],
    // 'alternar'   => [ProdutosController::class, 'alternar'],
    'login'      => [AuthController::class, 'login'],
    'autenticar' => [AuthController::class, 'autenticar'],
    'sair'       => [AuthController::class, 'logout'],
];

$acao = $_GET['acao'] ?? 'listar';

if (!isset($rotas[$acao])) {
    paginaNaoEncontrada();
    exit;
}

[$classe, $metodo] = $rotas[$acao];   // separa o par em duas variáveis
$controller = new $classe($pdo);      // cria SÓ o controller desta rota
$controller->$metodo();               // chama o método da rota