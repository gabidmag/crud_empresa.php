<?php
    $servidor = "localhost";
    $usuario  = "root";
    $senha    = "";
    $banco    = "projeto1"; 

    $conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

    // Verifica conexão
    if (!$conexao) {
        die("Erro de conexão: " . mysqli_connect_error());
    }

    // Verifica se o banco foi selecionado
    if (!mysqli_select_db($conexao, $banco)) {
        die("Erro ao selecionar o banco de dados: " . mysqli_error($conexao));
    }
?>