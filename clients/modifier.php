<?php
require '../config.php';

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

/* 1) نثبتو اللي client موجود ونجيبو بياناتو */
$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = :id");
$stmt->execute([":id" => $id]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    die("Client introuvable.");
}

$erreur = "";

/* 2) كان الفورم تبعث => UPDATE */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $ville = $_POST["ville"];

    /* email unique (مع استثناء نفس client) */
    $check = $pdo->prepare("SELECT id FROM clients WHERE email = :email AND id != :id");
    $check->execute([
        ":email" => $email,
        ":id" => $id
    ]);

    if ($check->rowCount() > 0) {
        $erreur = "⚠️ Cet email existe déjà !";
    } else {

        $up = $pdo->prepare("UPDATE clients SET nom = :nom, email = :email, ville = :ville WHERE id = :id");
        $up->execute([
            ":nom" => $nom,
            ":email" => $email,
            ":ville" => $ville,
            ":id" => $id
        ]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier Client</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0B0F1A] min-h-screen text-white flex items-center justify-center">

<div class="w-full max-w-lg bg-white/5 border border-white/20 rounded-3xl p-8 shadow-xl backdrop-blur-2xl">

  <h1 class="text-3xl font-bold mb-6 text-purple-300">
    ✏ Modifier Client
  </h1>

  <?php if($erreur != ""): ?>
    <div class="bg-red-500/20 text-red-300 p-4 rounded-xl mb-5">
      <?= htmlspecialchars($erreur) ?>
    </div>
  <?php endif; ?>

  <form method="POST" class="space-y-5">

    <input
      type="text"
      name="nom"
      value="<?= htmlspecialchars($client["nom"]) ?>"
      required
      class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 focus:outline-none focus:ring-2 focus:ring-emerald-400"
    >

    <input
      type="email"
      name="email"
      value="<?= htmlspecialchars($client["email"]) ?>"
      required
      class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 focus:outline-none focus:ring-2 focus:ring-purple-400"
    >

    <input
      type="text"
      name="ville"
      value="<?= htmlspecialchars($client["ville"]) ?>"
      required
      class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 focus:outline-none focus:ring-2 focus:ring-pink-400"
    >

    <button
      type="submit"
      class="w-full py-3 rounded-xl font-semibold bg-gradient-to-r from-purple-500 to-pink-500 hover:scale-105 transition"
    >
      💾 Enregistrer
    </button>

    <a href="index.php"
       class="block text-center text-gray-300 hover:text-white mt-3">
      ← Retour
    </a>

  </form>

</div>

</body>
</html>
