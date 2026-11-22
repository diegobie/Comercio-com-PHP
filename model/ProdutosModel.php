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

    public function getProduto(int $id): array
    {
        $sql = "SELECT * FROM roupas 
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}