# Formulario-com-e-sem-seguranca-
Este projeto é um laboratório de testes desenvolvido em PHP e MySQL que simula, de forma propositalmente vulnerável, falhas clássicas de segurança web: SQL Injection (SQLi) e Cross-Site Request Forgery (CSRF).

Tecnologias Utilizadas

Linguagem: PHP 8.x / HTML5 / CSS3
Banco de Dados: MySQL
Servidor Local: USBWebServer / XAMPP

Estrutura do Projeto:

* `form.html`: Formulário de cadastro de usuários (vulnerável a CSRF).
* `login.php`: Interface de autenticação de usuários.
* `grava.php`: Script backend responsável por processar o cadastro e autenticar os dados no MySQL (vulnerável a SQLi e CSRF).
* `cadastro.php`: Dashboard / Tela de sucesso exibida após a autenticação.
* `style.css`: Estilização visual do projeto.

 Vulnerabilidades Demonstradas:
 
 1. SQL Injection (SQLi)
Descrição: O script `grava.php` concatena diretamente os parâmetros `$_POST['email']` e `$_POST['senha']` nas instruções SQL sem a sanitização adequada (`mysqli_real_escape_string`) ou o uso de Prepared Statements.
Vetor de Ataque (Bypass de Autenticação):
-Entrada no campo de Email: `' OR '1'='1`
-Entrada com comentário SQL: `' OR 1=1 #`

 2. Cross-Site Request Forgery (CSRF)
Descrição: O endpoint de gravação não exige a validação de um Token Anti-CSRF vinculado à sessão do usuário, permitindo que formulários externos enviem requisições não autorizadas.

Como Executar Localmente? Dessa forma:

1. Clone este repositório para o diretório `root` ou `htdocs` do seu servidor web local (USBWebServer, XAMPP ou Laragon).
2. Inicie os serviços do Apache e MySQL.
3. Acesse o phpMyAdmin e crie o banco de dados executando o script:

CREATE DATABASE IF NOT EXISTS loginbd;
USE loginbd;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    senha VARCHAR(100) NOT NULL
);


Atenção: Este projeto necessita do USBWebServer (ou outro servidor local Apache/MySQL, como XAMPP ou Laragon) previamente baixado e em execução na máquina para que a conexão com o banco de dados e o processamento dos scripts PHP funcionem corretamente.

Verifique se os serviços de Apache e MySQL estão ativos no painel antes de acessar a aplicação.
O banco de dados padrão está configurado para o usuário `root` com a senha `usbw` na porta `3306`.
