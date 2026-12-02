<?php
// Inclui o arquivo de conexão
require_once 'conexao.php';

try {
    // 1. Prepara a query SQL para selecionar todos os produtos
    $sql = "SELECT id, nome, descricao, preco FROM produtos ORDER BY id DESC";
    $stmt = $pdo->query($sql);

    // 2. Executa a busca e armazena os resultados
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro ao buscar produtos: " . $e->getMessage());
}
?>

<h3>Lista de Produtos</h3>
<a href="cadastrar.php">Cadastrar Novo Produto</a>
<br><br>

<?php if (count($produtos) > 0): ?>
    <table border="1" style="width:100%; text-align: left;">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($produtos as $produto): ?>
            <tr>
                <td><?php echo htmlspecialchars($produto['id']); ?></td>
                <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                <td>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></td>
                <td>
                    <a href="editar.php?id=<?php echo $produto['id']; ?>">Editar</a> |
                    <a href="deletar.php?id=<?php echo $produto['id']; ?>" onclick="return confirm('Tem certeza que deseja excluir este produto?');">Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>Nenhum produto encontrado. Cadastre um novo produto.</p>
<?php endif; ?>