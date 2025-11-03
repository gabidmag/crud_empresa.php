

<h2>Cadastrar novo produto</h2>

<form action="index.php?pg=cadastra_produtos" method="post">
    <label>Produto:</label><br>
    <input type="text" name="produto" required><br><br>

    <label>Tipo:</label><br>
    <input type="text" name="tipo" required><br><br>

    <label>Preço:</label><br>
    <input type="number" step="0.01" name="preco" required><br><br>

    <button type="submit">Salvar</button>
</form>
