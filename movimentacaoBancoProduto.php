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
    $produtoID = $conexao->real_escape_string($_POST['produtoID']);
    $usuarioID = $conexao->real_escape_string($_POST['usuarioID']);
    $tipoMovimentacao = $conexao->real_escape_string($_POST['tipoMovimentacao']);
    $dataMovimentacao = $conexao->real_escape_string($_POST['dataMovimentacao']);
    $quantidade = $conexao->real_escape_string($_POST['quantidade']);

    $sql = "INSERT INTO `movimentacao` (`tipo`, `data`, `usuario_usuarioID`, `produtos_produtosID`) 
            VALUES ('".$tipoMovimentacao."', '".$dataMovimentacao."', '".$usuarioID."', '".$produtoID."');";

    $resultado = $conexao->query($sql);
    $sql3 = "SELECT * FROM `produtos` WHERE `produtosID` = '".$produtoID."';";
    $resultado3 = $conexao->query($sql3);
    $row3 = mysqli_fetch_array($resultado3);
    if($tipoMovimentacao == 0 && $row3[2] < $quantidade){
        
        $sql4 = "DELETE FROM `movimentacao` WHERE `movimentacaoID` = '".$conexao->insert_id."';";
        $resultado4 = $conexao->query($sql4);
        $conexao->close();
        header('Location: gestaoDeEstoque.php', true, 301);
        exit();
    } else {
        if(($row3[2] - $quantidade) < $row3[3] && $tipoMovimentacao == 0){
             
        }
    
        if($tipoMovimentacao == 1){
            $sql2 = "UPDATE `produtos` SET `quantidade` = `quantidade` + '".$quantidade."' WHERE `produtosID` = '".$produtoID."';";
        } else {
            $sql2 = "UPDATE `produtos` SET `quantidade` = `quantidade` - '".$quantidade."' WHERE `produtosID` = '".$produtoID."';";
        }
        $resultado2 = $conexao->query($sql2);
    }
    $conexao->close();
    header('Location: gestaoDeEstoque.php', true, 301);
    exit();
}

?>