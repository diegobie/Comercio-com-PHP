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

    public function listarCategoria(string $categoria): array
    {
         $sql = "SELECT id, nome, valor, estoque, imagem
                FROM roupas
                WHERE id= :usuario_id AND categoria= :categoria";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['categoria' => $categoria]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}