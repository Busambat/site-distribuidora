<?php

// Define cria constantes que nunca mudam de valor
// Configuração do endereço do servidor: "localhost" significa "esse computador"
define('HOST', 'localhost');

// Usuário padrão do XAMPP/WAMP é sempre "root"
define('USER', 'root');

// Senha padrão do XAMPP é sempre vazia, caso haja, é só colocar entre as ""
define('PASS', '');

// Nome exato do banco de dados criado no MySQL Workbench
define('BASE', 'distribuidora');

// "nem MySQLi" pega os dados acima e tenta bater na porta do banco
// A variável $conn guarda essa conexão aberta (será utilizado em todos os outros arquivos)
$conn = new MySQLi(HOST,USER,PASS,BASE);

?>