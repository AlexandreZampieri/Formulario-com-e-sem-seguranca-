<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


if (!isset($_SESSION['num1'])) {
    $_SESSION['num1'] = rand(1, 9);
    $_SESSION['num2'] = rand(1, 9);
}
$captcha_resposta_correta = $_SESSION['num1'] + $_SESSION['num2'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Cadastro Seguro</title>
</head>
<body>
    <div class="login">
        <h1>Cadastrar</h1>
        <form method="post" action="grava.php">
            
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <input type="email" name="email" placeholder="E-mail" required="required" />
            <input type="password" name="senha" placeholder="Senha" required="required" />

            <label style="color:#fff;">Quanto é <?php echo $_SESSION['num1'] . " + " . $_SESSION['num2']; ?>?</label>
            <input type="number" name="captcha" placeholder="Resposta" required="required" />

            <button type="submit" class="btn btn-primary btn-block btn-large">Cadastrar</button>
        </form>
    </div>
</body>
</html>