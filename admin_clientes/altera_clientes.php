<?php
require_once "config.inc.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $nome = $_POST['nome'] ?? '';
    $cidade = $_POST['cidade'] ?? '';
    $estado = $_POST['estado'] ?? '';

    if ($id === '' || $nome === '' || $cidade === '' || $estado === '') {
        die("⚠️ Preencha todos os campos corretamente.");
    }

    $sql = "UPDATE clientes 
            SET nome = '$nome', cidade = '$cidade', estado = '$estado' 
            WHERE id = $id";

    $resultado = mysqli_query($conexao, $sql);

    if ($resultado) {
        echo "<p>✅ Cliente atualizado com sucesso!</p>";
        echo "<a href='index.php?pg=admin_clientes'>Voltar para a lista</a>";
    } else {
        echo "Erro ao atualizar: " . mysqli_error($conexao);
    }
} else {
    echo "Requisição inválida.";
}
?>
