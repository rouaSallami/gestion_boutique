<?php
require '../config.php';

$produits = $pdo->query("SELECT * FROM produits ORDER BY id DESC");
$total = $pdo->query("SELECT COUNT(*) FROM produits")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Produits</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0B0F1A] min-h-screen text-white">
  <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/20 via-purple-500/10 to-pink-500/20 blur-3xl"></div>

  <div class="relative max-w-7xl mx-auto px-6 py-12">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10">
      <div>
        <h1 class="text-4xl font-extrabold tracking-tight">🛍 Produits</h1>
        <p class="text-gray-300 mt-2">Gestion des produits et du stock</p>
      </div>

      <div class="flex gap-4 items-center">
        <div class="px-5 py-3 rounded-2xl bg-white/10 backdrop-blur-xl border border-white/20">
          <p class="text-sm text-gray-300">Total</p>
          <p class="text-2xl font-bold text-emerald-400"><?= (int)$total ?></p>
        </div>

        <a href="ajouter.php"
           class="px-6 py-4 rounded-2xl font-semibold bg-gradient-to-r from-emerald-400 to-purple-500
                  hover:scale-105 transition transform shadow-lg shadow-emerald-500/30">
          ➕ Ajouter
        </a>
      </div>
    </div>

    <div class="rounded-3xl overflow-hidden border border-white/20 bg-white/5 backdrop-blur-2xl shadow-xl">
      <table class="w-full text-left">
        <thead class="bg-white/10 text-gray-200 uppercase text-sm tracking-wider">
          <tr>
            <th class="px-8 py-5">ID</th>
            <th class="px-8 py-5">Nom</th>
            <th class="px-8 py-5">Prix</th>
            <th class="px-8 py-5">Stock</th>
            <th class="px-8 py-5">Actif</th>
            <th class="px-8 py-5 text-center">Actions</th>
          </tr>
        </thead>

        <tbody>
          <?php foreach($produits as $p): ?>
            <?php
              $stock = (int)$p['stock'];
              $actif = (int)$p['actif'];
            ?>
            <tr class="border-t border-white/10 hover:bg-white/10 transition">
              <td class="px-8 py-5 font-bold text-emerald-300">#<?= (int)$p['id'] ?></td>

              <td class="px-8 py-5"><?= htmlspecialchars($p['nom']) ?></td>

              <td class="px-8 py-5 text-purple-300">
                <?= number_format((float)$p['prix'], 2) ?> DT
              </td>

              <td class="px-8 py-5">
                <?php if ($stock == 0): ?>
                  <span class="px-3 py-1 rounded-full bg-red-500/20 text-red-300 font-semibold">
                    Rupture (0)
                  </span>
                <?php elseif ($stock < 5): ?>
                  <span class="px-3 py-1 rounded-full bg-red-500/20 text-red-300 font-semibold">
                    Faible (<?= $stock ?>)
                  </span>
                <?php else: ?>
                  <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-semibold">
                    OK (<?= $stock ?>)
                  </span>
                <?php endif; ?>
              </td>

              <td class="px-8 py-5">
                <?php if ($actif == 1): ?>
                  <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-semibold">
                    Oui
                  </span>
                <?php else: ?>
                  <span class="px-3 py-1 rounded-full bg-gray-500/20 text-gray-300 font-semibold">
                    Non
                  </span>
                <?php endif; ?>
              </td>

              <td class="px-8 py-5 text-center">
                <div class="flex justify-center gap-3">
                  <a href="modifier.php?id=<?= (int)$p['id'] ?>"
                     class="px-4 py-2 rounded-xl bg-blue-500/30 hover:bg-blue-500/60 transition">
                    ✏ Modifier
                  </a>

                  <a href="supprimer.php?id=<?= (int)$p['id'] ?>"
                     class="px-4 py-2 rounded-xl bg-red-500/30 hover:bg-red-500/60 transition"
                     onclick="return confirm('Supprimer ce produit ?')">
                    🗑 Supprimer
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>

          <?php if ((int)$total === 0): ?>
            <tr>
              <td colspan="6" class="px-8 py-16 text-center text-gray-400">
                Aucun produit… Clique sur <span class="text-emerald-400 font-bold">Ajouter</span>.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>
</body>
</html>
