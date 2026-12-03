<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="auth.php" method="post">
        <label for="email">Email: </label>
        <br>
        <input type="text" id="email" name="email" placeholder="Digite seu email" required>
        <br><br>
        <label for="password">Senha: </label>
        <br>
        <input type="password" id="password" name="password" placeholder="Digite sua senha" required>
        <br><br>
        <button type="submit" class="botao">Entrar</button>
    </form>
</body>
</html>