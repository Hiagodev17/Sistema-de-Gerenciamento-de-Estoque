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
    $idProduto = $conexao->real_escape_string($_POST['idProduto']);
    $sql2 = "DELETE FROM `movimentacao` WHERE `produtos_produtosID` = '".$idProduto."';";
    $resultado2 = $conexao->query($sql2);
    
    $sql = "DELETE FROM `produtos` WHERE `produtosID` = '".$idProduto."';";

    $resultado = $conexao->query($sql);
    

    $conexao->close();
    header('Location: cadastrarProduto.php', true, 301);
    exit();
}

?>