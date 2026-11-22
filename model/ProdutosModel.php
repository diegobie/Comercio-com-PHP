<?php
class ProdutosModel extends Model
{
    public function listar(): array
    {
         $sql = "SELECT * FROM roupas ORDER BY estoque DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function filtrar(string $categoria): array
    {
         $sql = "SELECT * FROM roupas 
                WHERE LOWER(categoria) LIKE LOWER(:categoria)
                ORDER BY estoque DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['categoria' => '%' . trim($categoria) . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategorias(): array
    {
        $sql = "SELECT DISTINCT categoria FROM roupas";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getProduto(int $id): array|false
    {
        $sql = "SELECT * FROM roupas 
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ---------- Área do administrador ----------

    public function listarTodos(): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM roupas ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function criar(array $dados): int
    {
        $sql = "INSERT INTO roupas (nome, categoria, valor, estoque, descricao, imagem)
                VALUES (:nome, :categoria, :valor, :estoque, :descricao, :imagem)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'nome'      => $dados['nome'],
            'categoria' => $dados['categoria'],
            'valor'     => $dados['valor'],
            'estoque'   => $dados['estoque'],
            'descricao' => $dados['descricao'],
            'imagem'    => $dados['imagem'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function atualizar(int $id, array $dados): void
    {
        $sql = "UPDATE roupas
                   SET nome = :nome, categoria = :categoria, valor = :valor,
                       estoque = :estoque, descricao = :descricao, imagem = :imagem
                 WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id'        => $id,
            'nome'      => $dados['nome'],
            'categoria' => $dados['categoria'],
            'valor'     => $dados['valor'],
            'estoque'   => $dados['estoque'],
            'descricao' => $dados['descricao'],
            'imagem'    => $dados['imagem'],
        ]);
    }

    public function excluir(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM roupas WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() === 1;
    }
}