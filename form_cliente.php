<? include "conexao.php";?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Cliente</title>
</head>
<body>
    
    <h1>Novo Cliente</h1>

    <form action="salvar_cliente.php" method="POST">
        <label for="nome">Nome: </label>
        <input type="text" name="nome" required><br><br>
        
        <label for="email">E-mail: </label>
        <input type="text" name="email" required><br><br>
        
        <label for="telefone">Telefone: </label>
        <input type="text" name="telefone"> <br><br>
        
        <label for="cidade">Cidade: </label>
        <input type="text" name="cidade"><br><br>

        <label for="estado">Estado: </label>
        <input type="text" name="estado" maxlength="2"><br><br>

        <button type="submit">Salvar</button>

        <br>
        <div class="container">
            <a href="listar_clientes">Voltar</a>
        </div>
    </form>

    
</body>
</html>