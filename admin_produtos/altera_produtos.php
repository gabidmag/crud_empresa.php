<?php
require_once "config.inc.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id      = $_POST['id'] ?? '';
    $produto = $_POST['produto'] ?? '';
    $tipo    = $_POST['tipo'] ?? '';
    $preco   = $_POST['preco'] ?? '';

    if ($id === '' || $produto === '' || $tipo === '' || $preco === '') {
        die("⚠️ Preencha todos os campos corretamente.");
    }

    $sql = "UPDATE produtos 
            SET produto = '$produto', tipo = '$tipo', preco = '$preco' 
            WHERE id = $id";

    $resultado = mysqli_query($conexao, $sql);

    if ($resultado) {
        echo "<p>✅ Produto atualizado com sucesso!</p>";
        echo "<a href='index.php?pg=admin_produto'>Voltar para a lista</a>";
    } else {
        echo "Erro ao atualizar: " . mysqli_error($conexao);
    }
} else {
    echo "Requisição inválida.";
}
?>
