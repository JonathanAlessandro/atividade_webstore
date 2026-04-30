<?php include "conexao.php";

$id  = $_GET['id'];
$sql = "select * from clientes where id_cliente = $id;";
$result = $con -> query($sql);
$cliente = $result -> fetch_assoc();

?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
</head>
<body>
    <h1>Editar Cliente</h1>

    <form action="atualizar_cliente.php" method="post">
        <input type="hidden" name="id_cliente" value="<?php echo $cliente['id_cliente'];?>">
        <br><br>
        <label for="nome">Nome: </label>
        <input type="text" name="nome" value="<?php echo $cliente['nome'];?>" required>
        <br><br>
        <label for="email">E-mail: </label>
        <input type="text" name="email" value="<?php echo $cliente['email'];?>" required>
        <br><br>
        <label for="telefone">Telefone: </label>
        <input type="text" name="telefone" value="<?php echo $cliente['telefone'];?>">
        <br><br>
        <label for="cidade">Cidade: </label>
        <input type="text" name="cidade" value="<?php echo $cliente['cidade'];?>">
        <br><br>
        <label for="estado">Estado: </label>
        <input type="text" name="estado" maxlength="2" value="<?php echo $cliente['estado'];?>">
        <br><br>
        <button type="submit">Atualizar</button> <br>
        <div class="container">
            <a href="listar_clientes.php">Voltar</a>
        </div>
    </form>
<br>

</body>
</html>