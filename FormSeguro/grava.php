<?php
session_start();

if (!isset($_SESSION['tentativas'])) {
    $_SESSION['tentativas'] = 0;
}

if ($_SESSION['tentativas'] >= 5) {
    die("Acesso bloqueado por excesso de tentativas incorretas.");
}

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Ataque CSRF Detectado! Requisição negada.");
}

$captcha_esperado = ($_SESSION['num1'] ?? 0) + ($_SESSION['num2'] ?? 0);
$captcha_recebido = intval($_POST['captcha'] ?? 0);

if ($captcha_recebido !== $captcha_esperado) {
    echo "<script>alert('Resposta do Anti-Robô incorreta!'); window.location='login.php';</script>";
    exit;
}

$host  = "localhost";
$user  = "root";
$pass  = "usbw";
$banco = "loginbd";

$conexao = mysqli_connect($host, $user, $pass, $banco, 3306);
if (!$conexao) {
    die("Erro na conexão com o Banco de Dados");
}

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';
$acao  = $_POST['acao'] ?? 'cadastro';

if ($acao === 'login') {
    $stmt = $conexao->prepare("SELECT id, email FROM usuarios WHERE email = ? AND senha = ?");
    $stmt->bind_param("ss", $email, $senha);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado && $resultado->num_rows > 0) {
        $_SESSION['tentativas'] = 0;
        $_SESSION['email'] = $email;
        
        unset($_SESSION['csrf_token']);
        
        header('Location: cadastro.php');
        exit;
    } else {
        $_SESSION['tentativas']++;
        $restantes = 5 - $_SESSION['tentativas'];
        
        //removendo a exibicao do numero de tentativas, se quiser mostras, descomentar o bloco a seguir e comentar o posterior:
       /* echo "<script>
            alert('Usuário/Senha incorretos. Tentativas restantes: $restantes');
            window.location='login.php';
        </script>"; */

        echo "<script>
            alert('Usuário/Senha incorretos.');
            window.location='login.php';
        </script>";
        exit;
    }
} else {
    $stmt = $conexao->prepare("INSERT INTO usuarios (email, senha) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $senha);
    
    if ($stmt->execute()) {
        echo "<script>alert('Usuário cadastrado com sucesso!'); window.location='login.php';</script>";
    } else {
        echo "Erro ao cadastrar.";
    }
}

mysqli_close($conexao);
?>