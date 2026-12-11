<?php
require 'conexao.php';
$id = (int) ($_GET['id'] ?? 0);
$stm = $conexao->prepare('SELECT ofertas.*, usuarios.nome AS autor FROM ofertas JOIN usuarios ON usuarios.id = ofertas.id_usuario WHERE ofertas.id = ?');
$stm->execute([$id]);
$oferta = $stm->fetch(PDO::FETCH_ASSOC);
if (!$oferta) {
    exit('Oferta não encontrada!');
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['id'])) {
    $texto = trim($_POST['comentario'] ?? '');
    if ($texto !== '') {
        $stm = $conexao->prepare('INSERT INTO comentarios (id_usuario, id_oferta, comentario) VALUES (?, ?, ?)');
        $stm->execute([$_SESSION['id'], $id, $texto]);
    }
    header('Location: oferta.php?id=' . $id);
    exit;
}
$stm = $conexao->prepare('SELECT comentarios.*, usuarios.nome FROM comentarios JOIN usuarios ON usuarios.id = comentarios.id_usuario WHERE id_oferta = ? ORDER BY comentarios.id DESC');
$stm->execute([$id]);
$comentarios = $stm->fetchAll(PDO::FETCH_ASSOC);
?>
<meta charset="utf-8">
<h2><?= e($oferta['nome']) ?></h2>
<?php if (urlSegura($oferta['foto'])) { ?>
    <img src="<?= e($oferta['foto']) ?>" width="200" alt="Foto da oferta"><br>
<?php } ?>
Descrição: <?= e($oferta['descricao']) ?><br>
Valor: R$ <?= number_format($oferta['valor'], 2, ',', '.') ?><br>
Publicado por: <?= e($oferta['autor']) ?><br>
<?php if (urlSegura($oferta['link'])) { ?>
    <a href="<?= e($oferta['link']) ?>">Link da oferta</a><br>
<?php } ?>
<?php if (isset($_SESSION['id']) && $_SESSION['id'] == $oferta['id_usuario']) { ?>
    <form action="apagar.php" method="post">
        <input type="hidden" name="tipo" value="oferta">
        <input type="hidden" name="id" value="<?= $oferta['id'] ?>">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <button>Apagar oferta</button>
    </form>
<?php } ?>
<h3>Comentários</h3>
<?php if (isset($_SESSION['id'])) { ?>
    <form method="post">
        <textarea name="comentario" required></textarea><br>
        <button>Comentar</button>
    </form>
<?php } else { ?>
    <a href="login.php">Entre para comentar</a>
<?php } ?>
<?php foreach ($comentarios as $comentario) { ?>
    <p><?= e($comentario['nome']) ?>: <?= e($comentario['comentario']) ?></p>
    <?php if (isset($_SESSION['id']) && $_SESSION['id'] == $comentario['id_usuario']) { ?>
        <form action="apagar.php" method="post">
            <input type="hidden" name="tipo" value="comentario">
            <input type="hidden" name="id" value="<?= $comentario['id'] ?>">
            <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
            <button>Apagar comentário</button>
        </form>
    <?php } ?>
<?php } ?>
<a href="ofertas.php">Voltar</a>
