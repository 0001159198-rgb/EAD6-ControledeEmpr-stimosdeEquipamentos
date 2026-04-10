<?php
require_once 'funcoes.php';

$id = $_GET['id'] ?? null;
$id_eq = $_GET['eq'] ?? null;

if ($id && $id_eq) {
    $resultado = registrarDevolucao($pdo, $id, $id_eq);
}

header('Location: index.php');
exit;
?>