<?php

$hostname = "127.0.0.1";
$user = "root";
$password = "";
$database = "escola_db";

$conexao = new mysqli($hostname, $user, $password, $database);

if($conexao->connect_errno) {
    echo "Failed to connect to MySQL: " . $conexao->connect_error;
    exit();
} else{
    // Evita caracteres especiais (SQL Inject)
    $nome = $conexao->real_escape_string($_POST['nome']);
    $quantidade = $conexao->real_escape_string($_POST['quantidade']);
    $estoqueMin = $conexao->real_escape_string($_POST['estoqueMin']);


    $sql = "INSERT INTO produtos (`nome`, `quantidade`, `estoqueMin`)
            VALUES ('".$nome."', '".$quantidade."', '".$estoqueMin."');";
   
    $resultado = $conexao->query($sql);

    $conexao->close();
    header('Location: cadastrarProduto.php', true, 301);

}

?>