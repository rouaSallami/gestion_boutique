<?php
require '../config.php';

$erreur = "";

/* ✅ وقت الفورم يتبعث */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $client_id = (int)($_POST["client_id"] ?? 0);
    $date_commande = $_POST["date_commande"] ?? date('Y-m-d');
    $quantites = $_POST["quantite"] ?? []; // produit_id => quantite

    /* 1) نثبتو client موجود */
    $c = $pdo->prepare("SELECT id FROM clients WHERE id = :id");
    $c->execute([":id" => $client_id]);

    if ($c->rowCount() == 0) {
        $erreur = "Client introuvable.";
    } else {

        /* 2) نكوّنو items (كان اللي quantite > 0) */
        $items = [];
        foreach ($quantites as $produit_id => $qte) {
            $produit_id = (int)$produit_id;
            $qte = (int)$qte;

            if ($qte > 0) {
                $items[] = ["produit_id" => $produit_id, "quantite" => $qte];
            }
        }

        if (count($items) == 0) {
            $erreur = "Choisis au moins un produit (quantité > 0).";
        } else {

            try {
                /* 3) Transaction */
                $pdo->beginTransaction();

                /* 4) Insert commande */
                $insCo = $pdo->prepare("
                    INSERT INTO commandes (client_id, date_commande, statut)
                    VALUES (:client_id, :date_commande, 'En attente')
                ");
                $insCo->execute([
                    ":client_id" => $client_id,
                    ":date_commande" => $date_commande
                ]);

                $commande_id = (int)$pdo->lastInsertId();

                /* 5) Insert pivot + decrement stock */
                foreach ($items as $it) {

                    $pid = (int)$it["produit_id"];
                    $qte = (int)$it["quantite"];

                    /* نجيب stock + actif */
                    $p = $pdo->prepare("SELECT stock, actif FROM produits WHERE id = :id");
                    $p->execute([":id" => $pid]);
                    $prod = $p->fetch(PDO::FETCH_ASSOC);

                    if (!$prod) {
                        throw new Exception("Produit introuvable (ID=$pid).");
                    }

                    $stockActuel = (int)$prod["stock"];
                    $actif = (int)$prod["actif"];

                    if ($actif != 1) {
                        throw new Exception("Produit غير actif (ID=$pid).");
                    }

                    if ($qte > $stockActuel) {
                        throw new Exception("Stock insuffisant pour produit ID=$pid.");
                    }

                    /* pivot */
                    $insPivot = $pdo->prepare("
                        INSERT INTO commande_produit (commande_id, produit_id, quantite)
                        VALUES (:commande_id, :produit_id, :quantite)
                    ");
                    $insPivot->execute([
                        ":commande_id" => $commande_id,
                        ":produit_id" => $pid,
                        ":quantite" => $qte
                    ]);

                    /* update stock + actif */
                    $newStock = $stockActuel - $qte;
                    $newActif = ($newStock == 0) ? 0 : 1;

                    $up = $pdo->prepare("
                        UPDATE produits
                        SET stock = :stock, actif = :actif
                        WHERE id = :id
                    ");
                    $up->execute([
                        ":stock" => $newStock,
                        ":actif" => $newActif,
                        ":id" => $pid
                    ]);
                }

                $pdo->commit();

                header("Location: index.php");
                exit;

            } catch (Exception $e) {
                $pdo->rollBack();
                $erreur = "Erreur: " . $e->getMessage();
            }
        }
    }
}

/* ✅ نجيبو clients و produits (بعد POST زادة باش الفورم يبقى يخدم) */
$clients = $pdo->query("SELECT id, nom, email FROM clients ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);

$produits = $pdo->query("
  SELECT id, nom, prix, stock
  FROM produits
  WHERE actif = 1 AND stock > 0
  ORDER BY nom ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Créer une commande</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0B0F1A] min-h-screen text-white">
  <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/20 via-purple-500/10 to-pink-500/20 blur-3xl"></div>

  <div class="relative max-w-4xl mx-auto px-6 py-12">
    <div class="mb-8">
      <h1 class="text-4xl font-extrabold">🧾 Créer une commande</h1>
      <p class="text-gray-300 mt-2">Choisir un client + produits + quantités</p>
    </div>

    <div class="bg-white/5 border border-white/20 rounded-3xl p-8 backdrop-blur-2xl shadow-xl">

      <?php if($erreur != ""): ?>
        <div class="bg-red-500/20 text-red-300 p-4 rounded-xl mb-5">
          <?= htmlspecialchars($erreur) ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="space-y-7">

        <!-- Client -->
        <div>
          <label class="block text-sm text-gray-300 mb-2">Client</label>
          <select name="client_id" required
            class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20">
            <option value="">-- Choisir --</option>
            <?php foreach($clients as $c): ?>
              <option value="<?= (int)$c['id'] ?>">
                <?= htmlspecialchars($c['nom']) ?> (<?= htmlspecialchars($c['email']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Date -->
        <div>
          <label class="block text-sm text-gray-300 mb-2">Date commande</label>
          <input type="date" name="date_commande" required
            value="<?= date('Y-m-d') ?>"
            class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20">
        </div>

        <!-- Produits -->
        <div>
          <p class="text-sm text-gray-300 mb-3">Produits (quantité > 0)</p>

          <div class="space-y-3">
            <?php foreach($produits as $p): ?>
              <div class="flex items-center justify-between gap-4 bg-white/5 border border-white/10 rounded-2xl p-4">
                <div>
                  <p class="font-semibold"><?= htmlspecialchars($p['nom']) ?></p>
                  <p class="text-sm text-gray-300">
                    <?= number_format((float)$p['prix'], 2) ?> DT • Stock: <?= (int)$p['stock'] ?>
                  </p>
                </div>

                <input
                  type="number"
                  min="0"
                  max="<?= (int)$p['stock'] ?>"
                  name="quantite[<?= (int)$p['id'] ?>]"
                  value="0"
                  class="w-28 px-3 py-2 rounded-xl bg-white/10 border border-white/20"
                >
              </div>
            <?php endforeach; ?>

            <?php if (count($produits) == 0): ?>
              <div class="text-gray-300 bg-white/5 border border-white/10 rounded-2xl p-4">
                Aucun produit disponible (actif=1 et stock>0).
              </div>
            <?php endif; ?>
          </div>
        </div>

        <button type="submit"
          class="w-full py-4 rounded-2xl font-semibold bg-gradient-to-r from-emerald-400 to-purple-500 hover:scale-[1.02] transition">
          ✅ Créer
        </button>

        <a href="index.php" class="block text-center text-gray-300 hover:text-white">
          ← Retour
        </a>

      </form>
    </div>
  </div>
</body>
</html>
