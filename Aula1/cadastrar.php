<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Novo Produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topo" id="inicio">
        <h1>Cadastrar Produto</h1>
        <p>PDO com PHP</p>
    </header>
     <form action="salvar.php" method= "POST">
            <h2>👇Cadastre aqui👇</h2>
            <br>
            <label for="">Nome:</label>
            <input type="text" name="nome" require>

            <br>
            <br>

            <label for="">Preço: </label>
            <input type="number" name="preco">

            <br>
            <br>

            <label for="">Quantidade: </label>
            <input type="number" name="quantidade">
            
            <br>
            <br>

            <button type= "submit" class="botao">Cadastrar</button>
    </form>

    <a href="index.php" class= "botao">Página de Listagem</a>
</body>
</html>