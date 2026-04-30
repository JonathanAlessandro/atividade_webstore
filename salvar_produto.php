<?php include "conexao.php"; 

$nome = $_POST["nome"];
$preco = $_POST["preco"];
$estoque = $_POST["estoque"];
$id_categoria = $_POST["id_categoria"];


$sql = "insert into produtos(nome,preco,estoque,id_categoria) values ('$nome','$preco','$estoque','$id_categoria')";

if($con->query($sql)){

    echo "Produtos cadastrado com sucesso";
} else{
    echo("Erro ao cadastrar: ".$con->error);
}

echo("<br><a href='listar_clientes.php'>Voltar</a>");
?>