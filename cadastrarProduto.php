<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar PRODUTOS</title>
</head>
<body>
    <?php
        //iniciar uma sessão
        session_start();

         if (empty($_SESSION['usuarioID'])){
                
                header('Location: sair.php');
                exit();
        } else {
            echo '
            <span class="corBranca">PRODUTOS CADASTRADOS</span>
            ';
            echo '<br>';
            echo '<table border="1">
                    <tr>
                        <th>Nome</th>
                        <th>Quantidade Atual</th>
                        <th>Estoque Mínimo</th>
                    </tr>';
            $hostname = "127.0.0.1";
            $user = "root";
            $password = "";
            $database = "escola_db";
       
            $conexao = new mysqli($hostname,$user,$password,$database);

            $sql="SELECT * FROM `escola_db`.`produtos`;";
                 
            $resultado = $conexao->query($sql);
           
            
               
            while($row = mysqli_fetch_array($resultado)){
                echo '<tr>';
                echo '<td>'.$row[1].'</td>';
                echo '<td>'.$row[2].'</td>';
                echo '<td>'.$row[3].'</td>';
                echo '</tr>';
            
            }
            echo '</table>';
            $conexao -> close();
        }
    ?>
    <br>
    <form method="post" action="cadastrarBancoProduto.php">
        <label>>Nome: </label>
        <input type="text" name="nome" size="20"><br>

        <label>>Quantidade Atual: </label>
        <input type="text" name="quantidade" size="20"><br>
        
        <label>>Estoque Mínimo: </label>
        <input type="text" name="estoqueMin" size="20"><br>

        <input type="submit" value="CADASTRAR">
    </form>
    
    <br>
</body>
</html>