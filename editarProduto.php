<link rel="stylesheet" href="style.css">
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
    $nomeProduto = $conexao->real_escape_string($_POST['nomeProduto']);
    $quantidadeProduto = $conexao->real_escape_string($_POST['quantidadeProduto']);
    $estoqueMinProduto = $conexao->real_escape_string($_POST['estoqueMinProduto']);

    echo "EDIÇÃO DE PRODUTO <br><br>";

    echo "<script>
    function validarFormulario() {
    var nome = document.forms[0]['nomeProduto'].value.trim();
    var quantidade = document.forms[0]['quantidadeProduto'].value.trim();
    var estoqueMin = document.forms[0]['estoqueMinProduto'].value.trim();

    if (nome === '' || quantidade === '' || estoqueMin === '') {
        alert('Todos os campos devem ser preenchidos.');
        return false;
    }
    if (isNaN(quantidade) || isNaN(estoqueMin)) {
        alert('Quantidade e Estoque Mínimo devem ser números.');
        return false;
    }
    return confirm('Deseja alterar as informações ' + nome + '?');
    }
    </script>";


    echo "<form method='post' action='editarBancoProduto.php' onsubmit='return validarFormulario()'>
    <input type='hidden' name='idProduto' value='".$idProduto."'>
    <label>Nome: </label>
    <input type='text' name='nomeProduto' size='20' value='".$nomeProduto."'><br>
    <label>Quantidade Atual: </label>
    <input type='text' name='quantidadeProduto' size='20' value='".$quantidadeProduto."'><br>
    <label>Estoque Mínimo: </label>
    <input type='text' name='estoqueMinProduto' size='20' value='".$estoqueMinProduto."'><br><br>
    <input type='submit' value='SALVAR'>
    </form><br>";

    
    $conexao->close();
    echo "<a href='cadastrarProduto.php' class='botao'>Voltar</a>";
    exit();
}

?>