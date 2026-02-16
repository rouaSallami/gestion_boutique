<?php
require '../config.php';

/* 1) نجيب id من الرابط */
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

/* 2) نثبتو اللي client موجود */
$check = $pdo->prepare("SELECT id FROM clients WHERE id = :id");
$check->execute([":id" => $id]);

if ($check->rowCount() == 0) {
    die("Client introuvable.");
}

/* 3) نحذف */
$del = $pdo->prepare("DELETE FROM clients WHERE id = :id");
$del->execute([":id" => $id]);

/* 4) نرجعو للّiste */
header("Location: index.php");
exit;
