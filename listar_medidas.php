
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Medidas - Açaí-Express</title>
    <link rel="stylesheet" href="listar_medidas.css">
</head>
<body>

    <header>
        <h1>Açaí-Express 💜</h1>
        <p>Sistema de Gerenciamento e Pedidos</p>
    </header>

    <nav>
        <a href="index.html">Início</a>
        <a href="listar_produtos.php">Controle de Ingredientes</a>
        <a href="listar_pedidos.php">Pedidos</a>
    </nav>

    <main>
        <h2>Listagem de Medidas</h2>
        <hr>

        <p>Confira os tamanhos e valores dos copos disponíveis.</p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Tamanho (ML)</th>
                    <th>Valor</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>Copo Pequeno</td>
                    <td>300 ML</td>
                    <td>R$ 12,00</td>
                    <td>
                        <a href="editar_medida.php?id=1" class="editar">Editar</a>
                        <a href="excluir_medida.php?id=1" class="excluir" onclick="return confirm('Deseja realmente excluir esta medida?')">Excluir</a>
                    </td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Copo Médio</td>
                    <td>500 ML</td>
                    <td>R$ 16,00</td>
                    <td>
                        <a href="editar_medida.php?id=2" class="editar">Editar</a>
                        <a href="excluir_medida.php?id=2" class="excluir" onclick="return confirm('Deseja realmente excluir esta medida?')">Excluir</a>
                    </td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>Copo Grande</td>
                    <td>700 ML</td>
                    <td>R$ 20,00</td>
                    <td>
                        <a href="editar_medida.php?id=3" class="editar">Editar</a>
                        <a href="excluir_medida.php?id=3" class="excluir" onclick="return confirm('Deseja realmente excluir esta medida?')">Excluir</a>
                    </td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>Pote Família</td>
                    <td>1000 ML</td>
                    <td>R$ 25,00</td>
                    <td>
                        <a href="editar_medida.php?id=4" class="editar">Editar</a>
                        <a href="excluir_medida.php?id=4" class="excluir" onclick="return confirm('Deseja realmente excluir esta medida?')">Excluir</a>
                    </td>
                </tr>
            </tbody>
        </table>

        <a href="index.html" class="voltar">Voltar ao Início</a>
    </main>

    <footer>
        <p>© 2025 Açaí-Express</p>
    </footer>

</body>
</html>
