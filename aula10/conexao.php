<?php
session_start();
$conexao = new PDO('mysql:host=localhost;dbname=barrefertas;charset=utf8mb4', 'root', '');
$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$_SESSION['token'] ??= bin2hex(random_bytes(32));

function e($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function urlSegura($url) {
    return filter_var($url, FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($url, PHP_URL_SCHEME)), ['http', 'https']);
}
