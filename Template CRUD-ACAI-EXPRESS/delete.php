<?php
// Inclui o arquivo de conexão
require_once 'conexao.php';

// Obtém o ID do produto da URL (GET)
$id = $_GET['id'] ?? null; // Coleta o ID diretamente

if ($id) {
    try {
        // 1. Prepara a query SQL de DELETE
        $sql = "DELETE FROM produtos WHERE id = ?";
        $stmt = $pdo->prepare($sql);

        // 2. Executa a query, passando o ID (Segurança garantida pelo PDO)
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            $mensagem = "Produto com ID **" . htmlspecialchars($id) . "** excluído com sucesso!";
        } else {
            $mensagem = "Produto com ID **" . htmlspecialchars($id) . "** não encontrado para exclusão.";
        }
        
    } catch (PDOException $e) {
        $mensagem = "Erro ao excluir produto: " . $e->getMessage();
    }
} else {
    $mensagem = "ID do produto não fornecido.";
}
?>

<h3>Resultado da Exclusão</h3>
<p><?php echo $mensagem; ?></p>
<a href='buscar.php'>Voltar para a lista de produtos</a>