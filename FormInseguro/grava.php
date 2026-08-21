<?php
session_start();

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

// Conexão MySQL
$host  = "localhost";
$user  = "root";
$pass  = "usbw";
$banco = "loginbd";

$conexao = @mysqli_connect($host, $user, $pass, $banco, 3306) 
    or die("Problemas com a conexão do Banco de Dados");

// Consulta de autenticação vulnerável a SQL Injection
$sql = mysqli_query($conexao, "SELECT * FROM usuarios WHERE email = '$email' AND senha = '$senha'");

if ($sql && mysqli_num_rows($sql) > 0) {
    // Cria a sessão em caso de sucesso
    $_SESSION['email'] = $email;
    $_SESSION['senha'] = $senha;
    $_SESSION["sessiontime"] = time() + 60;

    // Redireciona para a página que exibe "logou"
    header('Location: cadastro.php');
    exit;
} else {
    // Caso de falha de autenticação
    session_unset();
    session_destroy();

    echo "<script>alert('Usuário e/ou senha inválidos'); window.location='login.php';</script>";
    exit;
}

mysqli_close($conexao);
?>