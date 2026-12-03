<?php

require_once "ProdutoDAO.php";

$idEnviado = $_GET['id'];

$produtoDAO = new ProdutoDAO();

$informacoes = $produtoDAO->buscarPorID($idEnviado);

if(!$informacoes){
    exit('Produto não encontrado!');
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar: <?=$infomacoes['nome']?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1 class="topo">Editar Produto</h1>

    <form action="atualizar.php" method='POST'>
        <label for="">Nome</label>
        <br>
        <input type="text" name= "nome" value="<?=$informacoes['nome']?>" required>
        <br>
        <br>

        <label for="">Preço</label>
        <br>
        <input type="text" name= "preco" value="<?=$informacoes['preco']?>" required>
        <br>
        <br>

        <label for="">Quantidade</label>
        <br>
        <input type="text" name= "quantidade" value="<?=$informacoes['quantidade']?>" required>
        <input type="hidden" name= "id" value= "<?=$informacoes['id']?>">

        <br><br>

        <button type="submit" class= "botao">Atualizar</button>
    </form>
</body>
</html>