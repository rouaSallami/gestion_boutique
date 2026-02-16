<?php
require '../config.php';

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$check = $pdo->prepare("SELECT id FROM produits WHERE id = :id");
$check->execute([":id" => $id]);

if ($check->rowCount() == 0) {
    die("Produit introuvable.");
}

$del = $pdo->prepare("DELETE FROM produits WHERE id = :id");
$del->execute([":id" => $id]);

header("Location: index.php");
exit;
