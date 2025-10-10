<html>
    <head>
        <title>.: Meu lindo site :.</title>
        <link rel="stylesheet" href="style.css">
   
        <style>
            .imagemLogo{
                width:8%;
                height:12%;
            }
           
            .tituloSite{
                position:absolute;
                top:22px;
                font-size:44px;
                text-shadow:2px 2px #ff0000;
            }

            .sair:link, .sair:visited {
            background-color: white;
            color: black;
            border: 2px solid green;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            }

            .sair:hover, .sair:active {
            background-color: green;
            color: white;
            }
        </style>
    </head>
   
    <body>
        <?php
            // iniciar uma sessão
            session_start();

            if (empty($_SESSION['usuarioID'])){
                
                header('Location: sair.php');
                exit();
            } else {
                echo '<nav class="barraNavegacao" style="background-color: grey; height:80px; width:100%;">
                <span class="corBranca">Bem vindo, '.$_SESSION['nome'].'</span>
                </nav>';
                echo '<br>';
                echo '<button value="Cadastrar Produtos" onclick="window.location.href=\'cadastrarProduto.php\'">Cadastrar Produtos</button>';
                echo '<br><br>';
                echo '<button value="Gestão de Estoque" onclick="window.location.href=\'gestaoDeEstoque.php\'">Gestão de Estoque</button>';
                
                
            }
/*
            $hostname = "127.0.0.1";
            $user = "root";
            $password = "";
            $database = "escola_db";
       
            $conexao = new mysqli($hostname,$user,$password,$database);

            $sql="SELECT * FROM `rede`.`mensagens`
                    WHERE `idDestino` = '".$_SESSION['idUsuario']."'
                    OR `idDestino` = '0';";
                 
            $resultado = $conexao->query($sql);
           
            echo '<hr>';
               
            while($row = mysqli_fetch_array($resultado)){
                echo $row[1];
                echo '<br>';
                echo 'Enviado por: '.$row[2].' no dia: '.$row[3].'.';
                echo '<br>';
                echo '<hr>';
                echo '<br>';
            }
            $conexao -> close();
           */
        ?>
        <br><br>
        <a href="sair.php" class='sair'>Sair</a>
    </body>
</html>