<?php // Inicia a interpretacao deste arquivo como codigo PHP.

$host = 'localhost'; // Define o endereco do servidor MySQL.
$dbname = 'sistema_reservas'; // Define o nome do banco de dados a ser usado.
$username = 'root'; // Define o usuario usado para autenticar no MySQL.
$password = ''; // Define a senha desse usuario; vazia neste ambiente.

try { // Inicia um bloco que permite tratar erros durante a conexao.
    $pdo = new PDO( // Cria uma conexao PDO com o banco de dados.
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4", // Informa o driver, servidor, banco e codificacao.
        $username, // Passa o nome do usuario do banco.
        $password // Passa a senha do usuario do banco.
    ); // Finaliza a criacao da conexao.

    $pdo->setAttribute( // Configura um atributo da conexao PDO.
        PDO::ATTR_ERRMODE, // Seleciona a configuracao que controla como erros sao reportados.
        PDO::ERRMODE_EXCEPTION // Faz com que erros do PDO gerem excecoes.
    ); // Finaliza a configuracao do modo de erro.

    $pdo->setAttribute( // Configura outro atributo da conexao PDO.
        PDO::ATTR_DEFAULT_FETCH_MODE, // Seleciona o formato padrao dos resultados consultados.
        PDO::FETCH_ASSOC // Retorna cada linha como um array associativo, com nomes das colunas.
    ); // Finaliza a configuracao do formato dos resultados.

} catch (PDOException $e) { // Captura uma excecao caso a conexao ou configuracao falhe.
    die("Erro na conexão: " . $e->getMessage()); // Exibe a mensagem de erro e encerra a execucao.
} // Finaliza o bloco de tratamento da excecao.