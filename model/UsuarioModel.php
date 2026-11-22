<?php
require_once __DIR__ . '/Model.php';

class UsuarioModel extends Model
{
    // ['id' => ..., 'nome' => ...] se e-mail e senha conferem; senão, false
    public function autenticar(string $email, string $senha): array|false
    {
        $stmt = $this->pdo->prepare("SELECT id, nome, perfil, senha FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return ['id' => $usuario['id'], 'nome' => $usuario['nome'], 'perfil' => $usuario['perfil']];
        }
        return false;
    }

    public function registrar(string $nome, string $email, string $senha): bool
    {
        // Verifica se o e-mail já está registrado
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->fetchColumn() > 0) {
            return false; // E-mail já registrado
        }

        // Insere o novo usuário
        $stmt = $this->pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)");
        return $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'senha' => password_hash($senha, PASSWORD_DEFAULT)
        ]);
    }
}
