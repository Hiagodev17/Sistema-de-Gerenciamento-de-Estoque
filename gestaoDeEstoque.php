<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GESTÃO DE ESTOQUE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        //iniciar uma sessão
        session_start();

         if (empty($_SESSION['usuarioID'])){
                
                header('Location: sair.php');
                exit();
        } else {
            echo '<form method="post" action="buscarProdutos.php">
            <label>Digite o nome do Produto: </label>
            <input type="text" name="nomeProduto" size="20"><br>
            <input type="submit" value="BUSCAR">
        </form>';
            echo '<br>
            <span class="corBranca">GESTÃO DE ESTOQUE</span>
            ';
            
            echo '<table border="1">
                    <tr>
                        <th>Nome</th>
                        <th>Quantidade Atual</th>
                        <th>Estoque Mínimo</th>
                        <th>Ações</th>
                        
                    </tr>';
            $hostname = "127.0.0.1";
            $user = "root";
            $password = "";
            $database = "escola_db";
       
            $conexao = new mysqli($hostname,$user,$password,$database);

            $sql="SELECT * FROM `escola_db`.`produtos`;";
                 
            $resultado = $conexao->query($sql);
           
            
            
            while($row = mysqli_fetch_array($resultado)){
                    $dados[] = $row[1];  
                }
            sort($dados);
            foreach($dados as $dado){
                    echo '<tr>' ;
                    $sql2="SELECT * FROM `escola_db`.`produtos` WHERE `nome` = '$dado';";
                    $resultado2 = $conexao->query($sql2);
                    while($row2 = mysqli_fetch_array($resultado2)){
                        echo '<td>'.$row2[1].'</td>';
                        echo '<td>'.$row2[2].'</td>';
                        echo '<td>'.$row2[3].'</td>';
                        echo '<td><form method="post" action="movimentacaoProduto.php">
                                <input type="hidden" name="produtoID" value="'.$row2[0].'">
                                <input type="submit" value="MOVIMENTAÇÃO">
                        </form>
                        </td';
                        
                        
                        
                        echo '</tr>';
                    }
                    echo '<br>';
                }
            echo '</table>';
            $conexao -> close();
        }
    
    ?>
    <br>
    
    
    <br>
    <a href='site.php' class='botao'>Voltar</a>
</body>
</html>