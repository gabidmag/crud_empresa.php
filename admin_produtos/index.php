<?php
    echo "<h1>Painel administrativo</h1>";
?>

<nav>
    <a href="index.php">Início</a>
    <a href="index.php?pg=admin_produto">Produtos</a>
    <a href="index.php?pg=admin_paginas">Administra Páginas</a>
    <a href="index.php?pg=admin_contato">Administrar Contatos</a>
</nav>

<?php
    if (empty($_GET['pg'])) {
        echo "<h3>Bem-vindo ao painel admin.</h3>";
    } else {
        $pg = $_GET['pg'];
        $arquivo = __DIR__ . "/$pg.php";

        if (file_exists($arquivo)) {
            include_once $arquivo;
        } else {
            echo "<p style='color:red;'>Página não encontrada. Arquivo não existe.</p>";
        }
    }
?>


