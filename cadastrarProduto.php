<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar PRODUTOS</title>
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
            <span >PRODUTOS CADASTRADOS</span>
            ';
            echo '<br>';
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
                echo '<tr>';
                echo '<td>'.$row[1].'</td>';
                echo '<td>'.$row[2].'</td>';
                echo '<td>'.$row[3].'</td>';
                echo '<td>
                <form method="post" action="editarProduto.php"> 
                <input type="hidden" name="idProduto" value="'.$row[0].'">
                <input type="hidden" name="nomeProduto" value="'.$row[1].'">
                <input type="hidden" name="quantidadeProduto" value="'.$row[2].'">
                <input type="hidden" name="estoqueMinProduto" value="'.$row[3].'">
                <input type="submit" value="EDITAR">
                </form>
                <br>
                <form method="post" action="excluirProduto.php" onsubmit="return confirm(\'Deseja excluir '.$row[1].' do sistema?\')">
                <input type="hidden" name="idProduto" value="'.$row[0].'">
                <input type="submit" value="EXCLUIR">
                </form>
                </td>';
                echo '</tr>';
            
            }
            echo '</table>';
            $conexao -> close();
        }
    ?>
    <br>
    <span>CADASTRAR PRODUTO</span>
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
    <a href='site.php' class='botao'>Voltar</a>
</body>
</html>