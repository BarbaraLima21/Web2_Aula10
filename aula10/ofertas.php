<?php
require 'conexao.php';
$ofertas = $conexao->query('SELECT * FROM ofertas ORDER BY id DESC');
?>
<meta charset="utf-8">
<h1>Barrefertas</h1>
<?php if (isset($_SESSION['id'])) { ?>
    Olá, <?= e($_SESSION['nome']) ?>!<br>
    <a href="nova_oferta.php">Nova oferta</a> | <a href="sair.php">Sair</a>
<?php } else { ?>
    <a href="login.php">Entrar</a> | <a href="cadastro.php">Cadastrar</a>
<?php } ?>
<?php foreach ($ofertas as $oferta) { ?>
    <hr>
    <a href="oferta.php?id=<?= e($oferta['id']) ?>">
        <?php if (urlSegura($oferta['foto'])) { ?>
            <img src="<?= e($oferta['foto']) ?>" width="150" alt="<?= e($oferta['nome']) ?>">
        <?php } ?>
        <?= e($oferta['nome']) ?>
    </a><br>
    R$ <?= number_format($oferta['valor'], 2, ',', '.') ?>
<?php } ?>
