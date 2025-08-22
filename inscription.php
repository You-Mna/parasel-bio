<?php
session_start();

// Si déjà connecté, redirection vers l’espace
if (isset($_SESSION['utilisateur'])) {
    header('Location: espace.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription - Parasel Bio</title>
  <link rel="stylesheet" href="assets/css/authentifier.css">
</head>
<body>

<div class="auth-container">
  <h1>Créer un compte</h1>

  <form action="traitement_inscription.php" method="POST">
    <label for="nom">Nom et Prénom :</label>
    <input type="text" id="nom" name="nom" required>

    <label for="telephone">Téléphone :</label>
    <input type="tel" id="telephone" name="telephone" required>

    <label for="email">Adresse email :</label>
    <input type="email" id="email" name="email" required>

    <label for="motdepasse">Mot de passe :</label>
    <input type="password" id="motdepasse" name="motdepasse" required>

    <button type="submit">S'inscrire</button>
  </form>

  <a href="index.php" class="retour">← Retour à l’accueil</a>
</div>

</body>
</html>
