<?php
abstract class Controller{

    protected function render(string $view, array $dados = []): void {
        extract($dados);
        require __DIR__ . '/../view/' . $view . '.php';
    }

    protected function redirecionar(string $acao): void{
        header("Location: index.php?acao=" . $acao);
        exit;
    }


    protected function exigirLogin(): void{
        if (($_SESSION['usuario_logado'] ?? false) !== true) {
            $this->redirecionar('login');
        }
    }

    // Só deixa passar quem está logado E tem perfil 'admin'.
    protected function exigirAdmin(): void{
        $this->exigirLogin();

        if (($_SESSION['usuario_perfil'] ?? '') !== 'admin') {
            $this->redirecionar('listar');
        }
    }
}