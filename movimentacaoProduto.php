<link rel="stylesheet" href="style.css">
<?php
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
    $produtoID = $conexao->real_escape_string($_POST['produtoID']);
    $sql = "SELECT quantidade, estoqueMin FROM produtos WHERE produtosID = '".$produtoID."';";
    $result = $conexao->query($sql);
    $row = $result->fetch_assoc();
    $estoqueAtual = $row['quantidade'];
    $estoqueMinimo = $row['estoqueMin'];

    

    echo "MOVIMENTAÇÕES DE PRODUTOS <br><br>";

    


    echo "<form method='post' action='movimentacaoBancoProduto.php' onsubmit='return validarMovimentacao()'>
    <input type='hidden' name='produtoID' value='".$produtoID."'>
    
    <input type='hidden' name='usuarioID' size='20' value='".$_SESSION['usuarioID']."'><br>
    <label>Quantidade</label><br>
    <input type='number' name='quantidade' size='20'><br><br>
    <label>Tipo de Movimentação: </label>
    <select name='tipoMovimentacao' >
        <option value='1'>Entrada</option>
        <option value='0'>Saída</option>
    </select><br><br>
    <label>Data: (YYYY-MM-DD) </label>
    <input type='text' name='dataMovimentacao' size='20'><br><br>
    <input type='submit' value='ENVIAR'>
    </form><br>";

    echo "
    <script>
    function validarMovimentacao() {
        var tipo = document.querySelector('[name=tipoMovimentacao]').value;
        var quantidade = parseInt(document.querySelector('[name=quantidade]').value);
        var estoqueAtual = " . (int)$estoqueAtual . ";
        var estoqueMinimo = " . (int)$estoqueMinimo . ";

        if (tipo == '0') { // Saída
            if (quantidade > estoqueAtual) {
                alert('Atenção: A quantidade de saída não pode ser maior que o estoque atual!');
                return false;
            }
            if ((estoqueAtual - quantidade) < estoqueMinimo) {
                var confirmar = confirm('Atenção: O estoque ficará abaixo do mínimo após esta saída. Deseja continuar mesmo assim?');
                if (!confirmar) {
                    return false;
                }
            }
        }
        return true;
    }
    </script>
    ";
    $conexao->close();
    echo "<a href='gestaoDeEstoque.php' class='botao'>Voltar</a>";
    exit();
}

?>