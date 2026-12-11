<?php
require 'conexao.php';
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (urlSegura($_POST['foto']) && urlSegura($_POST['link']) && is_numeric($_POST['valor']) && $_POST['valor'] >= 0) {
        $stm = $conexao->prepare('INSERT INTO ofertas (id_usuario, nome, descricao, foto, link, valor) VALUES (?, ?, ?, ?, ?, ?)');
        $stm->execute([$_SESSION['id'], $_POST['nome'], $_POST['descricao'], $_POST['foto'], $_POST['link'], $_POST['valor']]);
        header('Location: ofertas.php');
        exit;
    }
    echo 'Confira os links e o valor da oferta!';
}
?>
<meta charset="utf-8">
<h2>Nova oferta</h2>
<form method="post">
    Nome: <input name="nome" required><br>
    Descrição: <textarea name="descricao" required></textarea><br>
    Foto (URL): <input type="url" name="foto" required><br>
    Link: <input type="url" name="link" required><br>
    Valor: <input type="number" name="valor" step="0.01" min="0" required><br>
    <button>Salvar</button>
</form>
<a href="ofertas.php">Voltar</a>
