<?php
require_once "config.inc.php";

$id = $_REQUEST['id'] ?? 0;

$sql = "SELECT * FROM produtos WHERE id = $id";
$resultado = mysqli_query($conexao, $sql);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $produto = mysqli_fetch_assoc($resultado);
} else {
    die("Produto não encontrado!");
}
?>

<h2>Alterar Produto</h2>

<form action="index.php?pg=altera_produtos" method="post">
    <input type="hidden" name="id" value="<?=$produto['id']?>">

    <label>Nome do produto:</label><br>
    <input type="text" name="produto" value="<?=$produto['produto']?>" required><br><br>

    <label>Tipo:</label><br>
    <input type="text" name="tipo" value="<?=$produto['tipo']?>" required><br><br>

    <label>Preço:</label><br>
    <input type="number" step="0.01" name="preco" value="<?=$produto['preco']?>" required><br><br>

    <input type="submit" value="Salvar alterações">
</form>


