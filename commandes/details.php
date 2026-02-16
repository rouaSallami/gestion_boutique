<?php
require '../config.php';

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

/* 1) نثبتو commande موجودة + نجيبو client */
$coStmt = $pdo->prepare("
  SELECT co.*, c.nom AS client_nom, c.email AS client_email
  FROM commandes co
  INNER JOIN clients c ON c.id = co.client_id
  WHERE co.id = :id
");
$coStmt->execute([":id" => $id]);
$commande = $coStmt->fetch(PDO::FETCH_ASSOC);

if (!$commande) {
  die("Commande introuvable.");
}

/* 2) نجيبو produits متاع commande عبر pivot */
$itemsStmt = $pdo->prepare("
  SELECT p.nom, p.prix, cp.quantite,
         (p.prix * cp.quantite) AS sous_total
  FROM commande_produit cp
  INNER JOIN produits p ON p.id = cp.produit_id
  WHERE cp.commande_id = :id
");
$itemsStmt->execute([":id" => $id]);
$items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

/* 3) نحسب total */
$total = 0;
foreach ($items as $it) {
  $total += (float)$it["sous_total"];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Détails Commande</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0B0F1A] min-h-screen text-white">
  <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/20 via-purple-500/10 to-pink-500/20 blur-3xl"></div>

  <div class="relative max-w-5xl mx-auto px-6 py-12">

    <div class="flex justify-between items-start gap-6 mb-8">
      <div>
        <h1 class="text-4xl font-extrabold">📄 Détails commande #<?= (int)$commande['id'] ?></h1>
        <p class="text-gray-300 mt-2">
          Client: <span class="text-emerald-300 font-semibold"><?= htmlspecialchars($commande['client_nom']) ?></span>
          — <?= htmlspecialchars($commande['client_email']) ?>
        </p>
        <p class="text-gray-300 mt-1">
          Date: <?= htmlspecialchars($commande['date_commande']) ?> • Statut: <?= htmlspecialchars($commande['statut']) ?>
        </p>
      </div>

      <a href="index.php" class="px-4 py-2 rounded-xl bg-white/10 border border-white/20 hover:bg-white/20 transition">
        ← Retour
      </a>
    </div>

    <div class="bg-white/5 border border-white/20 rounded-3xl overflow-hidden shadow-xl">
      <table class="w-full text-left">
        <thead class="bg-white/10 text-gray-200 uppercase text-sm tracking-wider">
          <tr>
            <th class="px-6 py-4">Produit</th>
            <th class="px-6 py-4">Prix</th>
            <th class="px-6 py-4">Quantité</th>
            <th class="px-6 py-4 text-right">Sous-total</th>
          </tr>
        </thead>

        <tbody>
          <?php foreach($items as $it): ?>
            <tr class="border-t border-white/10 hover:bg-white/10 transition">
              <td class="px-6 py-4 font-semibold"><?= htmlspecialchars($it['nom']) ?></td>
              <td class="px-6 py-4 text-purple-300"><?= number_format((float)$it['prix'], 2) ?> DT</td>
              <td class="px-6 py-4"><?= (int)$it['quantite'] ?></td>
              <td class="px-6 py-4 text-right font-bold text-emerald-300">
                <?= number_format((float)$it['sous_total'], 2) ?> DT
              </td>
            </tr>
          <?php endforeach; ?>

          <?php if(count($items) == 0): ?>
            <tr>
              <td colspan="4" class="px-6 py-10 text-center text-gray-400">
                Aucun produit dans cette commande.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="mt-6 flex justify-end">
      <div class="bg-white/5 border border-white/20 rounded-2xl px-6 py-4">
        <p class="text-gray-300 text-sm">Total général</p>
        <p class="text-3xl font-extrabold text-emerald-400">
          <?= number_format((float)$total, 2) ?> DT
        </p>
      </div>
    </div>

  </div>
</body>
</html>
