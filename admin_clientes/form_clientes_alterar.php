<?php
require_once "config.inc.php";

$id = $_REQUEST['id'] ?? 0;

$sql = "SELECT * FROM clientes WHERE id = $id";
$resultado = mysqli_query($conexao, $sql);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $cliente = mysqli_fetch_assoc($resultado);
} else {
    die("Cliente não encontrado!");
}
?>

<h2>Alterar Cliente</h2>

<form action="index.php?pg=altera_clientes" method="post">
    <input type="hidden" name="id" value="<?=$cliente['id']?>">

    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?=$cliente['nome']?>" required><br><br>

    <label>Cidade:</label><br>
    <input type="text" name="cidade" value="<?=$cliente['cidade']?>" required><br><br>

    <label>Estado:</label><br>
    <input type="text" name="estado" value="<?=$cliente['estado']?>" required><br><br>

    <input type="submit" value="Salvar alterações">
</form>
