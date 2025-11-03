<?php
require_once "config.inc.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $cidade = $_POST['cidade'] ?? '';
    $estado = $_POST['estado'] ?? '';

    if ($nome === '' || $cidade === '' || $estado === '') {
        die("⚠️ Preencha todos os campos.");
    }

    $sql = "INSERT INTO clientes (nome, cidade, estado)
            VALUES ('$nome', '$cidade', '$estado')";

    $resultado = mysqli_query($conexao, $sql);

    if ($resultado) {
        echo "<p>✅ Cliente cadastrado com sucesso!</p>";
        echo "<a href='index.php?pg=admin_clientes'>Voltar para a lista</a>";
    } else {
        echo "Erro ao cadastrar: " . mysqli_error($conexao);
    }
}
?>
