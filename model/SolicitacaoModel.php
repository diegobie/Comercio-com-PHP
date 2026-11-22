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

        // Transação: ou baixa o estoque E cria o pedido, ou não faz nada.
        $this->pdo->beginTransaction();

        try {
            // FOR UPDATE trava a linha do produto até o commit, evitando que
            // dois clientes comprem a "última peça" ao mesmo tempo.
            $sql = "SELECT nome, valor, estoque
                      FROM roupas
                     WHERE id = :item_id
                       FOR UPDATE";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['item_id' => $item_id]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$item) {
                $this->pdo->rollBack();
                return ['sucesso' => false, 'mensagem' => 'O produto selecionado não existe.'];
            }

            if ($quantidade > (int) $item['estoque']) {
                $this->pdo->rollBack();
                return ['sucesso' => false, 'mensagem' => 'Quantidade maior que o estoque disponível.'];
            }

            // Baixa o estoque
            $stmt = $this->pdo->prepare("UPDATE roupas SET estoque = estoque - :quantidade WHERE id = :item_id");
            $stmt->execute(['quantidade' => $quantidade, 'item_id' => $item_id]);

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

            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e; // o controller já trata PDOException
        }

        return ['sucesso' => true, 'mensagem' => 'Solicitação realizada com sucesso!'];
    }

    public function cancelarSolicitacao(int $usuario_id, int $solicitacao_id): bool
{
    $this->pdo->beginTransaction();

    try {
        // Só cancela pedido do próprio usuário e ainda pendente
        $sql = "SELECT item_id, quantidade
                  FROM pedidos
                 WHERE id = :id
                   AND usuario_id = :usuario_id
                   AND status = 'pendente'
                   FOR UPDATE";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $solicitacao_id, 'usuario_id' => $usuario_id]);
        $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$pedido) {
            $this->pdo->rollBack();
            return false;
        }

        // Marca o pedido como cancelado
        $stmt = $this->pdo->prepare("UPDATE pedidos SET status = 'cancelada' WHERE id = :id");
        $stmt->execute(['id' => $solicitacao_id]);

        // Devolve as peças ao estoque
        $stmt = $this->pdo->prepare("UPDATE roupas SET estoque = estoque + :quantidade WHERE id = :item_id");
        $stmt->execute(['quantidade' => $pedido['quantidade'], 'item_id' => $pedido['item_id']]);

        $this->pdo->commit();
        return true;
    } catch (Throwable $e) {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
        throw $e;
    }
}
}
