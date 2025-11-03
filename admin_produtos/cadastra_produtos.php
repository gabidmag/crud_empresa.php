<?php
// cadastra_produtos.php
require_once "config.inc.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produto = $_POST['produto'] ?? '';
    $tipo    = $_POST['tipo'] ?? '';
    $preco   = $_POST['preco'] ?? '';

    if ($produto === '' || $tipo === '' || $preco === '') {
        die("Preencha todos os campos.");
    }

   
    $sql = "INSERT INTO produtos (produto, tipo, preco)
            VALUES ('$produto', '$tipo', '$preco')";

    $resultado = mysqli_query($conexao, $sql);

    if ($resultado) {
        echo "<p>Produto cadastrado com sucesso!</p>";
        echo "<a href='index.php?pg=admin_produto'>Voltar para a lista de produtos</a>";
    } else {
        echo "Erro ao cadastrar produto: " . mysqli_error($conexao);
    }
} else {
    echo "Requisição inválida.";
}
?>


