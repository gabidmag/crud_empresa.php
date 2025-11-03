<?php
require_once "config.inc.php";

$id = $_GET['id'] ?? 0;

if ($id) {
    $sql = "DELETE FROM clientes WHERE id = $id";
    $resultado = mysqli_query($conexao, $sql);

    if ($resultado) {
        echo "<p> Cliente excluído com sucesso!</p>";
    } else {
        echo "Erro ao excluir: " . mysqli_error($conexao);
    }
} else {
    echo "ID inválido.";
}

echo "<br><a href='index.php?pg=admin_clientes'>Voltar para a lista</a>";
?>
