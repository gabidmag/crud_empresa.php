<?php
echo "<h1>Painel Administrativo - Clientes</h1>";
?>

<nav>
    <a href="index.php">Início</a>
    <a href="index.php?pg=admin_clientes">Clientes</a>
</nav>

<?php
if (empty($_GET['pg'])) {
    echo "<h3>Bem-vindo ao painel de clientes.</h3>";
} else {
    $pg = $_GET['pg'];
    $arquivo = __DIR__ . "/$pg.php";

    if (file_exists($arquivo)) {
        include_once $arquivo;
    } else {
        echo "<p style='color:red;'>Página não encontrada.</p>";
    }
}
?>

