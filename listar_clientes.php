<?php include "conexao.php";?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes</title>
</head>
<body>

    <h1>Cadastro de Clientes</h1>

    <div class="container">
        <a href="form_cliente.php">Cadastrar novo cliente</a>
    </div>
        <br><br>

    <table border = "1" cellpadding = "8">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th>Cidade</th>
            <th>Estado</th>
            <th>Data Cadastro</th>
            <th>Ações</th>
        </tr>

        <?php 

            $sql = "select * from clientes;";
            $result = $con -> query($sql);

            while ($row = $result -> fetch_assoc()){
                echo "<tr>
                    <td>{$row['id_cliente']}</td>
                    <td>{$row['nome']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['telefone']}</td>
                    <td>{$row['cidade']}</td>
                    <td>{$row['estado']}</td>
                    <td>{$row['data_cadastro']}</td>
                    <td>
                        <a href = 'editar_cliente.php?id={$row['id_cliente']}'>Editar</a>
                    </td>
                </tr>";
            }
        ?>

    </table>
</body>
</html>