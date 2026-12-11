<?php
require 'conexao.php';
if (!isset($_SESSION['id'])) {
    exit('Faça o login!');
}
if ($_SERVER['REQUEST_METHOD'] != 'POST' || !hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
    exit('Requisição inválida!');
}
$id = (int) ($_POST['id'] ?? 0);
$usuario = $_SESSION['id'];
$tipo = $_POST['tipo'] ?? '';

if ($tipo == 'comentario') {
    $stm = $conexao->prepare('DELETE FROM comentarios WHERE id = ? AND id_usuario = ?');
    $stm->execute([$id, $usuario]);
} elseif ($tipo == 'oferta') {
    $conexao->beginTransaction();
    $stm = $conexao->prepare('SELECT id FROM ofertas WHERE id = ? AND id_usuario = ? FOR UPDATE');
    $stm->execute([$id, $usuario]);
    if (!$stm->fetch()) {
        $conexao->rollBack();
        exit('Você não pode apagar esta oferta!');
    }
    $stm = $conexao->prepare('DELETE FROM comentarios WHERE id_oferta = ?');
    $stm->execute([$id]);
    $stm = $conexao->prepare('DELETE FROM ofertas WHERE id = ? AND id_usuario = ?');
    $stm->execute([$id, $usuario]);
    $conexao->commit();
} else {
    exit('Opção inválida!');
}
header('Location: ofertas.php');
exit;
