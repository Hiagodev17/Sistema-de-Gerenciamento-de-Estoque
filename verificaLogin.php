<?php
    //Iniciar uma sessão
    session_start();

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
        $emailUsuario = $conexao->real_escape_string($_POST['emailUsuario']);
        $senha = $conexao->real_escape_string($_POST['senha']);

        $sql = "SELECT * FROM `usuario`
                WHERE `email` = '".$emailUsuario."'
                AND `senha` = '".$senha."'
                ;";
   
        $resultado = $conexao->query($sql);

        if($resultado->num_rows != 0){
            $row = $resultado-> fetch_array();
            $_SESSION['usuarioID'] = $row[0];
            $_SESSION['nome'] = $row[1];
            $conexao->close();
            header('Location: site.php', true, 301);
            exit();
        } else{
            echo "Usuário ou senha inválidos!";
            echo "<br><a href='index.php'>Voltar</a>";
            $conexao->close();
        }

       

    }



?>