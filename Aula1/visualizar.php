<?php

require_once "ProdutoDAO.php";

$idInformado = $_GET['id'];

$produtoDAO = new ProdutoDAO();
$informacoes = $produtoDAO->buscarPorID($idInformado);

if(!$informacoes){
    exit('Produto não encontrado!');
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produto: <?=$informacoes['nome']?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1 class="topo">Visualizar Produto</h1>

    <p><b>ID: </b><?=$informacoes['id']?></p>
    <p><b>Nome: </b><?=$informacoes['nome']?></p>
    <p><b>Preço: </b><?=$informacoes['preco']?></p>
    <p><b>Quantidade: </b><?=$informacoes['quantidade']?></p>
    <a href="index.php" class= "botao">Voltar para a listagem dos produtos</a>
</body>
</html>