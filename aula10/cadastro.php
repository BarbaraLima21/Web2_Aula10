<?php
require 'conexao.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    if ($nome && filter_var($email, FILTER_VALIDATE_EMAIL) && $senha !== '') {
        $stm = $conexao->prepare('SELECT id FROM usuarios WHERE email = ?');
        $stm->execute([$email]);
        if ($stm->fetch()) {
            echo 'E-mail já cadastrado!';
        } else {
            $stm = $conexao->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)');
            $stm->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
            header('Location: login.php');
            exit;
        }
    } else {
        echo 'Preencha os dados corretamente!';
    }
}
?>
<meta charset="utf-8">
<h2>Cadastro</h2>
<form method="post">
    Nome: <input name="nome" required><br>
    E-mail: <input type="email" name="email" required><br>
    Senha: <input type="password" name="senha" required><br>
    <button>Cadastrar</button>
</form>
<a href="login.php">Login</a>
