<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css"> 
    <title>Login</title>
</head>
<body>
<div class="login">
    <h1>Preencha as Informações</h1><br>
    
    <!-- Redirecionando para grava.php para processar os dados -->
    <form method="post" action="grava.php">
        <input type="text" name="email" placeholder="User:" required="required" id="email"/>
        <input type="password" name="senha" placeholder="Senha:" required="required" id="senha"/>
        <button type="submit" class="btn btn-primary btn-block btn-large">Login / Entrar</button>
    </form><br>

    <a href="form.html">
        <button type="button" class="btn btn-primary btn-block btn-large">Ir para Cadastro</button>
    </a>
</div>
</body>
</html>