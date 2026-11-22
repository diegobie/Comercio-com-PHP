<?php
class AuthController extends Controller
{
    private UsuarioModel $usuarioModel;

    public function __construct(PDO $pdo)
    {
        $this->usuarioModel = new UsuarioModel($pdo);
    }

    // era controller/login.php
    public function login(): void
    {
        if (($_SESSION['usuario_logado'] ?? false) === true) {
            $this->redirecionar('listar');
        }

        $erro = $_SESSION['erro_login'] ?? '';
        unset($_SESSION['erro_login']);
         $this->render('login_view', ['erro' => $erro]);
    }

    public function cadastro(): void {
        if (($_SESSION['usuario_logado'] ?? false) === true) {
                $this->redirecionar('listar');
            }

        $erro = $_SESSION['erro_login'] ?? '';
        unset($_SESSION['erro_login']);

        $this->render('cadastro_view', ['erro' => $erro]);
    }

    public function registrar(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('cadastro');
        }

        $nome = htmlspecialchars(trim($_POST['nome'] ?? ''));
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $senha = htmlspecialchars(trim($_POST['senha'] ?? ''));
        $confirmacao = htmlspecialchars(trim($_POST['confirmacao'] ?? ''));

        if ($nome && $email && $senha && $confirmacao) {
            if ($senha === $confirmacao) {
                try {
                    if ($this->usuarioModel->registrar($nome, $email, $senha)) {
                        $_SESSION['erro_login'] = "Cadastro realizado com sucesso! Faça login.";
                        $this->redirecionar('login');
                    } else {
                        $_SESSION['erro_login'] = "Erro ao registrar usuário. Tente novamente.";
                    }
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $_SESSION['erro_login'] = "Erro ao registrar usuário. Tente novamente.";
                }
            } else {
                $_SESSION['erro_login'] = "As senhas não coincidem.";
            }
        } else {
            $_SESSION['erro_login'] = "Todos os campos são obrigatórios.";
        }

        $this->redirecionar('cadastro');
    }
    // era controller/autenticar.php
    public function autenticar(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirecionar('login');
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $senha = $_POST['senha'] ?? '';

        if ($email && $senha !== '') {
            try {

                $usuario = $this->usuarioModel->autenticar($email, $senha);

                if ($usuario !== false) {
                    session_regenerate_id(true);

                    $_SESSION['usuario_logado'] = true;
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_nome'] = $usuario['nome'];
                    $_SESSION['usuario_perfil'] = $usuario['perfil'];

                    // admin cai direto no painel; cliente comum vê a loja
                    $this->redirecionar($usuario['perfil'] === 'admin' ? 'admin_produtos' : 'listar');
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
            }
        }

        $_SESSION['erro_login'] = "E-mail ou senha incorretos.";
        $this->redirecionar('login');
    }

    // era controller/logout.php
    public function logout(): void{
        $_SESSION = [];
        session_destroy();
        $this->redirecionar('login');
    }

}
