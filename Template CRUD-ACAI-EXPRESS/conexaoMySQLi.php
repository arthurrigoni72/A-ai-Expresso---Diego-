<?php

$host = 'localhost';
$user = 'root';
$pass = ''; // Senha padrão do XAMPP é vazia
$db = 'mysql'; // Substitua pelo nome real do seu banco

// Cria a instância de conexão
$mysqli = new mysqli($host, $user, $pass, $db);

// Verifica se houve erro na conexão
if ($mysqli->connect_errno) {
    // Em um ambiente de produção, registre o erro e mostre uma mensagem genérica
    // No desenvolvimento, você pode mostrar o erro
    die("Falha na conexão com MySQLi: " . $mysqli->connect_error);
}

// Define o charset para evitar problemas com acentuação
$mysqli->set_charset("utf8mb4");

echo "Conexão com MySQLi estabelecida com sucesso!";

// Exemplo de consulta (opcional):
/*
$resultado = $mysqli->query('SELECT "Olá, MySQLi!" as mensagem');
$row = $resultado->fetch_assoc();
echo "<br>" . $row['mensagem'];
$resultado->free(); // Libera o resultado
*/

// Fechar a conexão ao final do script
// $mysqli->close();

?>