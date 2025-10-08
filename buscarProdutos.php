<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>buscaDados</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   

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
    $nomeProduto = $conexao->real_escape_string($_POST['nomeProduto']);

    $sql="SELECT * FROM `escola_db`.`produtos` where `nome` LIKE '%".$nomeProduto."%';";
                 
            $resultado = $conexao->query($sql);
           echo '<table border="1">
                    <tr>
                        <th>Nome</th>
                        <th>Quantidade Atual</th>
                        <th>Estoque Mínimo</th>
                    </tr>';
            echo '<hr>';
            while($row = mysqli_fetch_array($resultado)){
                echo '<tr>';
                echo '<td>'.$row[1].'</td>';
                echo '<td>'.$row[2].'</td>';
                echo '<td>'.$row[3].'</td>';
                echo '</tr>';
            }
            $conexao -> close();  
            echo '</table>';
            echo '<br>';
            echo "<br>";
            echo "<a href='cadastrarProduto.php' class='botao'>Voltar</a>";

}

?>
</body>
</html>