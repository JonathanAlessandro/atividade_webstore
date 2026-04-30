<?php include "conexao.php";?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Cadastro de Produtos</h1>
    <div class="container">
        <a href="form_produto.php">Cadastrar novo Produto</a>
    </div>
        <br><br>

    <table border = "1" cellpadding = "8">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preco</th>
            <th>Estoque</th>
            <th>Categoria</th>
            <th>Ações</th>
        </tr>

        <?php 

            $sql = "select * from produtos;";
            $result = $con -> query($sql);

            while ($row = $result -> fetch_assoc()){
                echo "<tr>
                    <td>{$row['id_produto']}</td>
                    <td>{$row['nome']}</td>
                    <td>{$row['preco']}</td>
                    <td>{$row['estoque']}</td>
                    <td>{$row['id_categoria']}</td>
                    <td>
                        <a href = 'editar_produto.php?id={$row['id_produto']}'>Editar</a>
                    </td>
                </tr>";
            }
        ?>

    </table>
</body>
</html>