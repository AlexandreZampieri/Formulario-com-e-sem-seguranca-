<?php
session_start();

if (!isset($_SESSION['tentativas'])) {
    $_SESSION['tentativas'] = 0;
}


if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$_SESSION['num1'] = rand(1, 9);
$_SESSION['num2'] = rand(1, 9);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Login Seguro</title>
</head>
<body>
    <div class="login">
        <h1>Login</h1>
        
        <?php if ($_SESSION['tentativas'] >= 5): ?>
            <p style="color: red; text-align: center;">
                <strong>Acesso Bloqueado!</strong><br>Você excedeu o limite de tentativas incorretas.
            </p>
        <?php else: ?>
            <form method="post" action="grava.php">
                <input type="hidden" name="acao" value="login">
                <!-- Token para CSRF -->
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <input type="text" name="email" placeholder="E-mail ou Usuário" required="required" />
                <input type="password" name="senha" placeholder="Senha" required="required" />

                <!-- Anti-Robo, conta de matematica -->
                <label style="color:#fff;">Anti-Robô: Quanto é <?php echo $_SESSION['num1'] . " + " . $_SESSION['num2']; ?>?</label>
                <input type="number" name="captcha" placeholder="Resultado" required="required" />

                <button type="submit" class="btn btn-primary btn-block btn-large">Entrar</button>
            </form>

            <!-- Nesse trecho ha um texto referente a quantidade de tentativas, porem por seguranca nao iremos exibir essa informacao. -->
            <!-- 
            <p style="color:#aaa; text-align:center; margin-top:10px;">
                Tentativas restantes: <?php echo (5 - $_SESSION['tentativas']); ?>
            </p>
            -->
        <?php endif; ?>
    </div>
</body>
</html>