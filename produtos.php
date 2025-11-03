<?php

    require_once "admin_produtos/config.inc.php";
    $sql = "SELECT * FROM projeto1.produtos";
    $resultado = mysqli_query($conexao, $sql);

    if (!$resultado) {
    die("Erro na consulta SQL: " . mysqli_error($conexao));
    }

?>
<div class="container mt-3">
    <h2>Produtos da Empresa</h2>
    <p>Detalhes dos nossos produtos por tipo e preço</p>
    <table class="table table-dark table-hover">
        <thead>
        <tr>
            <th>Produtos</th>
            <th>Tipo</th>
            <th>Preço</th>
        </tr>
        </thead>
        <tbody>
        <?php
            while($produtos = mysqli_fetch_array($resultado)){
        ?>
        <tr>
            <td><?=$produtos['produto']?></td>
            <td><?=$produtos['tipo']?></td>
            <td><?=$produtos['preco']?></td>
        </tr>
        <?php
            }
        ?>
        </tbody>
    </table>
</div>