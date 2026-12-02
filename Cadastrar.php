<?php
// Inclui o arquivo de conexão
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Coleta os dados diretamente das superglobais
    $nome = $_POST['nome'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $preco = $_POST['preco'] ?? ''; // Coletado como string, o PDO lida com a tipagem

    // 2. Checagem básica de campos obrigatórios
    if (!empty($nome) && !empty($preco)) {
        try {
            // 3. Prepara a query SQL com placeholders (?)
            $sql = "INSERT INTO produtos (nome, descricao, preco) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);

            // 4. Executa a query. O PDO garante a segurança.
            $stmt->execute([$nome, $descricao, $preco]);

            echo "Produto **" . htmlspecialchars($nome) . "** cadastrado com sucesso! <br><a href='buscar.php'>Ver produtos</a>";

        } catch (PDOException $e) {
            echo "Erro ao cadastrar produto: " . $e->getMessage();
        }
    } else {
        echo "Dados inválidos. Por favor, preencha o nome e o preço.";
    }
}
?>

<h3>Cadastrar Novo Produto</h3>
<form method="POST" action="cadastrar.php">
    <label for="nome">Nome:</label><br>
    <input type="text" id="nome" name="nome" required><br><br>

    <label for="descricao">Descrição:</label><br>
    <textarea id="descricao" name="descricao"></textarea><br><br>

    <label for="preco">Preço:</label><br>
    <input type="number" id="preco" name="preco" step="0.01" required><br><br>

    <input type="submit" value="Cadastrar Produto">
</form>