<?php
require '../config.php';

/* عرض commandes مع JOIN client */
$commandes = $pdo->query("
  SELECT 
    co.id, co.date_commande, co.statut,
    c.nom AS client_nom,
    COALESCE(SUM(p.prix * cp.quantite), 0) AS total_commande
  FROM commandes co
  INNER JOIN clients c ON c.id = co.client_id
  LEFT JOIN commande_produit cp ON cp.commande_id = co.id
  LEFT JOIN produits p ON p.id = cp.produit_id
  GROUP BY co.id, co.date_commande, co.statut, c.nom
  ORDER BY co.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Commandes</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0B0F1A] min-h-screen text-white">

<div class="max-w-6xl mx-auto px-6 py-12">

  <div class="flex justify-between items-center mb-8">
    <div>
      <h1 class="text-4xl font-extrabold">📦 Commandes</h1>
      <p class="text-gray-300 mt-2">Liste des commandes</p>
    </div>

    <a href="ajouter.php"
       class="px-6 py-4 rounded-2xl font-semibold bg-gradient-to-r from-emerald-400 to-purple-500 hover:scale-105 transition">
      ➕ Nouvelle commande
    </a>
  </div>

  <div class="bg-white/5 border border-white/20 rounded-3xl overflow-hidden shadow-xl">

    <table class="w-full text-left">
      <thead class="bg-white/10 uppercase text-sm text-gray-200">
        <tr>
          <th class="px-6 py-4">ID</th>
          <th class="px-6 py-4">Client</th>
          <th class="px-6 py-4">Date</th>
          <th class="px-6 py-4">Statut</th>
          <th class="px-6 py-4">Total</th>
          <th class="px-6 py-4 text-center">Détails</th>
        </tr>
      </thead>

      <tbody>
        <?php foreach($commandes as $co): ?>
          <tr class="border-t border-white/10 hover:bg-white/10 transition">
            <td class="px-6 py-4 font-bold text-emerald-300">
              #<?= (int)$co['id'] ?>
            </td>

            <td class="px-6 py-4">
              <?= htmlspecialchars($co['client_nom']) ?>
            </td>

            <td class="px-6 py-4">
              <?= htmlspecialchars($co['date_commande']) ?>
            </td>

            <td class="px-6 py-4">
              <span class="px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 font-semibold">
                <?= htmlspecialchars($co['statut']) ?>
              </span>
            </td>

            <td class="px-6 py-4 font-bold text-emerald-300">
  <?= number_format((float)$co['total_commande'], 2) ?> DT
</td>


            <td class="px-6 py-4 text-center">
              <a href="details.php?id=<?= (int)$co['id'] ?>"
                 class="px-4 py-2 rounded-xl bg-blue-500/30 hover:bg-blue-500/60 transition">
                👁 Voir
              </a>
            </td>
          </tr>
        <?php endforeach; ?>

        <?php if(count($commandes) == 0): ?>
          <tr>
            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
              Aucune commande pour le moment.
            </td>
          </tr>
        <?php endif; ?>

      </tbody>
    </table>

  </div>

</div>

</body>
</html>
