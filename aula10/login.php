<?php
require 'conexao.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stm = $conexao->prepare('SELECT * FROM usuarios WHERE email = ?');
    $stm->execute([$_POST['email']]);
    $usuario = $stm->fetch(PDO::FETCH_ASSOC);
    if ($usuario && password_verify($_POST['senha'], $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        header('Location: ofertas.php');
        exit;
    }
    echo 'E-mail ou senha incorretos!';
}
?>
<meta charset="utf-8">
<h2>Login</h2>
<form method="post">
    E-mail: <input type="email" name="email" required><br>
    Senha: <input type="password" name="senha" required><br>
    <button>Entrar</button>
</form>
<a href="cadastro.php">Cadastrar</a> | <a href="ofertas.php">Ofertas</a>
