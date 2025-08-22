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
  <title>Connexion - Parasel Bio</title>
  <link rel="stylesheet" href="assets/css/authentifier.css">
</head>
<body>

<div class="auth-container">
  <h1>Se Connecter</h1>
  
  <form action="traitement_connexion.php" method="POST">
    <label for="email">Adresse e-mail ou téléphone :</label>
    <input type="text" id="email" name="email" required>

    <label for="motdepasse">Mot de passe :</label>
    <input type="password" id="motdepasse" name="motdepasse" required>

    <button type="submit">Se connecter</button>
  </form>

  <p class="redirect">
    Vous n'avez pas encore de compte ? <a href="inscription.php">Créez-en un ici</a>.
  </p>

  <a href="index.php" class="retour">← Retour à l’accueil</a>
</div>

</body>
</html>

