<?php
require '../config.php';

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = :id");
$stmt->execute([":id" => $id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {
    die("Produit introuvable.");
}

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = $_POST["nom"];
    $prix = (float)$_POST["prix"];
    $stock = (int)$_POST["stock"];

    if ($prix < 0) {
        $erreur = "❌ Prix négatif interdit.";
    } elseif ($stock < 0) {
        $erreur = "❌ Stock négatif interdit.";
    } else {

        $actif = ($stock == 0) ? 0 : 1;

        $up = $pdo->prepare("
            UPDATE produits
            SET nom = :nom, prix = :prix, stock = :stock, actif = :actif
            WHERE id = :id
        ");

        $up->execute([
            ":nom" => $nom,
            ":prix" => $prix,
            ":stock" => $stock,
            ":actif" => $actif,
            ":id" => $id
        ]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Modifier Produit</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0B0F1A] min-h-screen text-white flex justify-center items-center">

<div class="w-full max-w-lg bg-white/5 border border-white/20 rounded-3xl p-8">

<h1 class="text-3xl font-bold mb-6 text-purple-300">✏ Modifier Produit</h1>

<?php if($erreur != ""): ?>
  <div class="bg-red-500/20 text-red-300 p-4 rounded-xl mb-5">
    <?= htmlspecialchars($erreur) ?>
  </div>
<?php endif; ?>

<form method="POST" class="space-y-5">

  <input type="text" name="nom"
    value="<?= htmlspecialchars($produit['nom']) ?>"
    class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20">

  <input type="number" step="0.01" name="prix"
    value="<?= htmlspecialchars($produit['prix']) ?>"
    class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20">

  <input type="number" name="stock"
    value="<?= htmlspecialchars($produit['stock']) ?>"
    class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20">

  <button class="w-full py-3 rounded-xl bg-gradient-to-r from-purple-500 to-pink-500 font-semibold">
    💾 Enregistrer
  </button>

  <a href="index.php" class="block text-center text-gray-300 mt-3">← Retour</a>

</form>
</div>

</body>
</html>
