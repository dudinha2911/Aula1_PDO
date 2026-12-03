<?php

require_once 'verificarLogin.php';
require_once 'ProdutoDAO.php';


//Cria um objeto da classe ProdutoDAO 
$produto = new ProdutoDAO();

$informacoesProdutos = $produto->listar();


// echo '<pre>';
// var_dump($informacoesProdutos);
// echo '<pre>';

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informações Produtos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topo" id="inicio">
        <h2>Olá, <?= $_SESSION['nome'] ?>!</h2>
        <form action="sair.php" method="post">
            <button type="submit" class="botao">Sair</button>
        </form>
        <hr>
        <h1>Produtos Cadastrados</h1>
        <p>PDO com PHP</p>
    </header>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Quantidade</th>
            <th>Visualizar</th>
            <th>Editar</th>
            <th>Excluir</th>
        </tr>
    </thead>
    <tbody>
        <?php
            foreach($informacoesProdutos as $produto){
                 ?>
                <tr>
                    <td><?=$produto['id']?></td>
                    <td><?=$produto['nome']?></td>
                    <td><?=$produto['preco']?></td>
                    <td><?=$produto['quantidade']?></td>
                    <!-- Visulizar -->
                    <td><a href="visualizar.php?id=<?=$produto['id']?>" class= "botao">Visualizar</a></td>
                    <!-- Editar -->
                    <td><a href="editar.php?id=<?=$produto['id']?>" class= "botao">Editar</a></td>
                    <!-- Excluir -->
                    <td>
                        <form action="excluir.php" method="post">
                            <input type="hidden" value="<?= $produto['id'] ?> "name="id">
                            <button type="submit" class="botao">Excluir</button>
                        </form>
                    </td>
                 </tr>
                <?php
                }
            ?>
    </tbody>
    </table>
    <br>
    <a href="cadastrar.php" class= "botao">Cadastrar um novo produto</a>
    <br><br><br>
    <a href="cadastrarPedido.php"class= "botao">Cadastrar Novo Pedido</a>
</body>
</html>