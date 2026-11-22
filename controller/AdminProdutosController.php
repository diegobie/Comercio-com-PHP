<?php
class AdminProdutosController extends Controller
{
    private ProdutosModel $produtosModel;

    public function __construct(PDO $pdo)
    {
        $this->produtosModel = new ProdutosModel($pdo);
    }

    // Tela "Meus produtos": grade com todos os produtos
    public function listar(): void
    {
        $this->exigirAdmin();

        $erros   = $_SESSION['erros_admin']   ?? [];
        $sucesso = $_SESSION['sucesso_admin'] ?? '';
        unset($_SESSION['erros_admin'], $_SESSION['sucesso_admin']);

        $produtos = [];
        try {
            $produtos = $this->produtosModel->listarTodos();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erros[] = 'Não foi possível carregar a lista de produtos.';
        }

        $this->render('admin_produtos_view', [
            'produtos' => $produtos,
            'erros'    => $erros,
            'sucesso'  => $sucesso,
        ]);
    }

    // Formulário vazio (Cadastrar produto)
    public function novo(): void
    {
        $this->exigirAdmin();
        $this->mostrarFormulario(null);
    }

    // Formulário preenchido (Editar produto)
    public function editar(): void
    {
        $this->exigirAdmin();

        $id = filter_input(INPUT_GET, 'id_produto', FILTER_VALIDATE_INT);
        $produto = $this->buscarProduto($id);

        $this->mostrarFormulario($produto);
    }

    public function salvar(): void
    {
        $this->exigirAdmin();
        $this->exigirPost('admin_produtos');

        [$dados, $erros] = $this->lerFormulario();

        if ($erros) {
            $_SESSION['erros_admin'] = $erros;
            $_SESSION['dados_admin'] = $dados;
            $this->redirecionar('admin_novo');
        }

        try {
            $this->produtosModel->criar($dados);
            $_SESSION['sucesso_admin'] = 'Produto cadastrado com sucesso!';
            $this->redirecionar('admin_produtos');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['erros_admin'] = ['Não foi possível cadastrar o produto.'];
            $_SESSION['dados_admin'] = $dados;
            $this->redirecionar('admin_novo');
        }
    }

    public function atualizar(): void
    {
        $this->exigirAdmin();
        $this->exigirPost('admin_produtos');

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $this->buscarProduto($id); // garante que o produto existe

        [$dados, $erros] = $this->lerFormulario();
        $destino = 'admin_editar&id_produto=' . $id;

        if ($erros) {
            $_SESSION['erros_admin'] = $erros;
            $_SESSION['dados_admin'] = $dados;
            $this->redirecionar($destino);
        }

        try {
            $this->produtosModel->atualizar($id, $dados);
            $_SESSION['sucesso_admin'] = 'Produto atualizado com sucesso!';
            $this->redirecionar('admin_produtos');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['erros_admin'] = ['Não foi possível atualizar o produto.'];
            $_SESSION['dados_admin'] = $dados;
            $this->redirecionar($destino);
        }
    }

    public function excluir(): void
    {
        $this->exigirAdmin();
        $this->exigirPost('admin_produtos');

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            $_SESSION['erros_admin'] = ['Produto inválido.'];
            $this->redirecionar('admin_produtos');
        }

        try {
            if ($this->produtosModel->excluir($id)) {
                $_SESSION['sucesso_admin'] = 'Produto excluído com sucesso.';
            } else {
                $_SESSION['erros_admin'] = ['Produto não encontrado.'];
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());

            // 23000 = violação de chave estrangeira (produto já tem pedidos)
            $_SESSION['erros_admin'] = [
                $e->getCode() === '23000'
                    ? 'Este produto já tem pedidos e não pode ser excluído. Zere o estoque para tirá-lo de venda.'
                    : 'Não foi possível excluir o produto.'
            ];
        }

        $this->redirecionar('admin_produtos');
    }

    // ---------- auxiliares ----------

    private function exigirPost(string $acaoSeNao): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar($acaoSeNao);
        }
    }

    // Busca o produto ou volta para a lista se o id for inválido/inexistente
    private function buscarProduto(int|false|null $id): array
    {
        if (!$id || $id <= 0) {
            $this->redirecionar('admin_produtos');
        }

        try {
            $produto = $this->produtosModel->getProduto($id);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $produto = false;
        }

        if (!$produto) {
            $_SESSION['erros_admin'] = ['Produto não encontrado.'];
            $this->redirecionar('admin_produtos');
        }

        return $produto;
    }

    // $produto = null  -> cadastro | array -> edição
    private function mostrarFormulario(?array $produto): void
    {
        $erros = $_SESSION['erros_admin'] ?? [];
        $dados = $_SESSION['dados_admin'] ?? null;
        unset($_SESSION['erros_admin'], $_SESSION['dados_admin']);

        // se o envio anterior falhou, mostra o que a pessoa digitou
        $campos = $dados ?? $produto ?? [
            'nome' => '', 'categoria' => '', 'valor' => '',
            'estoque' => '', 'descricao' => '', 'imagem' => '',
        ];

        $this->render('admin_form_view', [
            'editando' => $produto !== null,
            'id'       => $produto['id'] ?? null,
            'campos'   => $campos,
            'erros'    => $erros,
        ]);
    }

    // Lê e valida o POST. Retorna [dados, erros]
    private function lerFormulario(): array
    {
        $dados = [
            'nome'      => trim($_POST['nome'] ?? ''),
            'categoria' => mb_strtolower(trim($_POST['categoria'] ?? '')),
            'valor'     => trim($_POST['valor'] ?? ''),
            'estoque'   => trim($_POST['estoque'] ?? ''),
            'descricao' => trim($_POST['descricao'] ?? ''),
            'imagem'    => trim($_POST['imagem'] ?? ''),
        ];
        $erros = [];

        $textos = [
            'nome' => 'Nome', 'categoria' => 'Categoria',
            'descricao' => 'Descrição', 'imagem' => 'Imagem',
        ];
        foreach ($textos as $campo => $rotulo) {
            if ($dados[$campo] === '') {
                $erros[] = "$rotulo é obrigatório.";
            } elseif (mb_strlen($dados[$campo]) > 100) {
                $erros[] = "$rotulo deve ter no máximo 100 caracteres.";
            }
        }

        $valor = str_replace(',', '.', $dados['valor']);
        if (!is_numeric($valor) || (float) $valor < 0) {
            $erros[] = 'Preço deve ser um número maior ou igual a zero.';
        } else {
            $dados['valor'] = round((float) $valor, 2);
        }

        $estoque = filter_var($dados['estoque'], FILTER_VALIDATE_INT);
        if ($estoque === false || $estoque < 0) {
            $erros[] = 'Estoque deve ser um número inteiro maior ou igual a zero.';
        } else {
            $dados['estoque'] = $estoque;
        }

        return [$dados, $erros];
    }
}
