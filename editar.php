<?php
// Inclui o arquivo de conexão
require_once 'conexao.php';

// Obtém o ID do produto da URL (GET)
$id = $_GET['id'] ?? null;
$produto = null;

if ($id) {
    try {
        // 1. Busca os dados do produto para preencher o formulário
        $sql = "SELECT id, nome, descricao, preco FROM produtos WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $produto = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$produto) {
            die("Produto não encontrado.");
        }

    } catch (PDOException $e) {
        die("Erro ao buscar produto para edição: " . $e->getMessage());
    }
} else {
    die("ID do produto não fornecido.");
}

// Lógica de ATUALIZAÇÃO (ocorre após o envio do formulário POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 2. Coleta os dados diretamente das superglobais
    $nome_novo = $_POST['nome'] ?? '';
    $descricao_nova = $_POST['descricao'] ?? '';
    $preco_novo = $_POST['preco'] ?? '';
    $id_para_atualizar = $_POST['id'] ?? null; // ID enviado via campo oculto do formulário

    // 3. Checagem básica
    if (!empty($nome_novo) && !empty($preco_novo) && !empty($id_para_atualizar)) {
        try {
            // 4. Prepara e executa o UPDATE
            $sql_update = "UPDATE produtos SET nome = ?, descricao = ?, preco = ? WHERE id = ?";
            $stmt_update = $pdo->prepare($sql_update);

            // 5. Executa a query com os novos valores (Segurança garantida pelo PDO)
            $stmt_update->execute([$nome_novo, $descricao_nova, $preco_novo, $id_para_atualizar]);

            echo "Produto **" . htmlspecialchars($nome_novo) . "** atualizado com sucesso! <br><a href='buscar.php'>Voltar para a lista</a>";
            
            // Atualiza a variável $produto para refletir as novas informações no formulário
            $produto['nome'] = $nome_novo;
            $produto['descricao'] = $descricao_nova;
            $produto['preco'] = $preco_novo;

        } catch (PDOException $e) {
            echo "Erro ao atualizar produto: " . $e->getMessage();
        }
    } else {
        echo "Dados inválidos para atualização.";
    }
}

// Formulário de Edição (mantido igual)
?>

<h3>Editar Produto: <?php echo htmlspecialchars($produto['nome']); ?></h3>

<form method="POST" action="editar.php?id=<?php echo $produto['id']; ?>">
    <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">

    <label for="nome">Nome:</label><br>
    <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($produto['nome']); ?>" required><br><br>

    <label for="descricao">Descrição:</label><br>
    <textarea id="descricao" name="descricao"><?php echo htmlspecialchars($produto['descricao']); ?></textarea><br><br>

    <label for="preco">Preço:</label><br>
    <input type="number" id="preco" name="preco" step="0.01" value="<?php echo number_format($produto['preco'], 2, '.', ''); ?>" required><br><br>

    <input type="submit" value="Atualizar Produto">
</form>
<p><a href='buscar.php'>Cancelar e voltar para a lista</a></p>
