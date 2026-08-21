<?php
session_start();

// Verifica se existe uma sessão ativa
if (!isset($_SESSION['email'])) {
    // Se não estiver logado, redireciona de volta para o login
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Área Restrita</title>
</head>
<body>
    <div class="login">
        <h1>logou</h1>
        <p>Bem-vindo, <?php echo htmlspecialchars($_SESSION['email']); ?>!</p>
        <br>
        <a href="logout.php"><button class="btn btn-primary btn-block btn-large">Sair</button></a>
    </div>
</body>
</html>