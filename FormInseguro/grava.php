<?php
session_start();

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$host  = "localhost";
$user  = "root";
$pass  = "usbw";
$banco = "loginbd";

$conexao = @mysqli_connect($host, $user, $pass, $banco, 3306) 
    or die("Problemas com a conexão do Banco de Dados");

$sql = mysqli_query($conexao, "SELECT * FROM usuarios WHERE email = '$email' AND senha = '$senha'");

if ($sql && mysqli_num_rows($sql) > 0) {
    $_SESSION['email'] = $email;
    $_SESSION['senha'] = $senha;
    $_SESSION["sessiontime"] = time() + 60;

    header('Location: cadastro.php');
    exit;
} else {
    session_unset();
    session_destroy();

    echo "<script>alert('Usuário e/ou senha inválidos'); window.location='login.php';</script>";
    exit;
}

mysqli_close($conexao);
?>
