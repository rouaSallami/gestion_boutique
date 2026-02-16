<?php
require '../config.php';

$erreur = "";

/* 1) كان الفورم تبعث */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $ville = $_POST["ville"];

    /* 2) نثبتو email unique */
    $check = $pdo->prepare("SELECT * FROM clients WHERE email = :email");
    $check->execute([
        ":email" => $email
    ]);

    if ($check->rowCount() > 0) {
        $erreur = "⚠️ Cet email existe déjà !";
    } else {

        /* 3) INSERT */
        $sql = "INSERT INTO clients (nom, email, ville)
                VALUES (:nom, :email, :ville)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":nom" => $nom,
            ":email" => $email,
            ":ville" => $ville
        ]);

        /* 4) رجوع للصفحة الرئيسية */
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter Client</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0B0F1A] min-h-screen text-white flex items-center justify-center">

<div class="w-full max-w-lg bg-white/5 border border-white/20 rounded-3xl p-8 shadow-xl backdrop-blur-2xl">

  <h1 class="text-3xl font-bold mb-6 text-emerald-400">
    ➕ Ajouter un Client
  </h1>

  <!-- Erreur -->
  <?php if($erreur != ""): ?>
    <div class="bg-red-500/20 text-red-300 p-4 rounded-xl mb-5">
      <?= htmlspecialchars($erreur) ?>
    </div>
  <?php endif; ?>

  <form method="POST" class="space-y-5">

    <input
      type="text"
      name="nom"
      placeholder="Nom du client"
      required
      class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 focus:outline-none focus:ring-2 focus:ring-emerald-400"
    >

    <input
      type="email"
      name="email"
      placeholder="Email"
      required
      class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 focus:outline-none focus:ring-2 focus:ring-purple-400"
    >

    <input
      type="text"
      name="ville"
      placeholder="Ville"
      required
      class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 focus:outline-none focus:ring-2 focus:ring-pink-400"
    >

    <button
      type="submit"
      class="w-full py-3 rounded-xl font-semibold bg-gradient-to-r from-emerald-400 to-purple-500 hover:scale-105 transition"
    >
      ✅ Ajouter
    </button>

    <a href="index.php"
       class="block text-center text-gray-300 hover:text-white mt-3">
      ← Retour
    </a>

  </form>
</div>

</body>
</html>
