<?php
require_once __DIR__ . '/Model.php';

class SolicitacaoModel extends Model
{
    // Lista os produtos que ainda possuem estoque.
    public function listarItensDisponiveis(): array
    {
        $sql = "SELECT id, nome, valor, estoque
                  FROM roupas
                 WHERE estoque > 0
              ORDER BY nome";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPorUsuario(int $usuario_id): array
    {
        $sql = "SELECT p.id, p.item_id, p.quantidade, p.valor_unitario,
                       p.valor_total, p.data_solicitacao, p.status,
                       r.nome AS item_nome
                  FROM pedidos p
                  INNER JOIN roupas r ON r.id = p.item_id
                 WHERE p.usuario_id = :usuario_id
              ORDER BY p.data_solicitacao DESC, p.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['usuario_id' => $usuario_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function criarSolicitacao(int $usuario_id, int $item_id, int $quantidade): array
    {
        if ($quantidade < 1) {
            return ['sucesso' => false, 'mensagem' => 'Informe uma quantidade válida.'];
        }

        $sql = "SELECT nome, valor, estoque
                  FROM roupas
                 WHERE id = :item_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['item_id' => $item_id]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$item) {
            return ['sucesso' => false, 'mensagem' => 'O produto selecionado não existe.'];
        }

        if ($quantidade > (int) $item['estoque']) {
            return ['sucesso' => false, 'mensagem' => 'Quantidade maior que o estoque disponível.'];
        }

        $valor_unitario = (float) $item['valor'];
        $valor_total = $valor_unitario * $quantidade;

        $sql = "INSERT INTO pedidos
                    (usuario_id, item_id, quantidade, valor_unitario,
                     valor_total, data_solicitacao, status)
                VALUES
                    (:usuario_id, :item_id, :quantidade, :valor_unitario,
                     :valor_total, NOW(), 'pendente')";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'usuario_id' => $usuario_id,
            'item_id' => $item_id,
            'quantidade' => $quantidade,
            'valor_unitario' => $valor_unitario,
            'valor_total' => $valor_total
        ]);

        return ['sucesso' => true, 'mensagem' => 'Solicitação realizada com sucesso!'];
    }

    public function cancelarSolicitacao(int $usuario_id, int $solicitacao_id): bool
    {
        $sql = "UPDATE pedidos
                   SET status = 'cancelada'
                 WHERE id = :id
                   AND usuario_id = :usuario_id
                   AND status = 'pendente'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id' => $solicitacao_id,
            'usuario_id' => $usuario_id
        ]);

        return $stmt->rowCount() === 1;
    }
}
