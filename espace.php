<?php
//session_start();

// Vérifie si l'utilisateur est connecté
//if (!isset($_SESSION['utilisateur'])) {
    //header('Location: connexion.php');
  //  exit;
//}
//$utilisateur = $_SESSION['utilisateur'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon espace - Parasel Bio</title>
    <link rel="stylesheet" href="assets/css/espace.css"> <!-- Chemin corrigé -->
</head>
<body>

<?php include 'includes/header.php'; ?> <!-- Menu latéral -->

<main class="espace-container">

    <!-- Titre principal -->
    <h1 class="titre-espace">Mon espace</h1>

    <!-- Bandeau d’accueil -->
    <div class="bandeau-bienvenue">
        <p>Bonjour, <?= htmlspecialchars($utilisateur['prenom']) ?> 👋</p>
        <p>Bienvenue dans votre espace personnel</p>
    </div>

    <!-- Bloc informations personnelles -->
    <div class="bloc-infos">
        <h2>Mes informations</h2>
        <p><strong>Nom :</strong> <?= htmlspecialchars($utilisateur['nom']) ?></p>
        <p><strong>Prénom :</strong> <?= htmlspecialchars($utilisateur['prenom']) ?></p>
        <p><strong>Email :</strong> <?= htmlspecialchars($utilisateur['email']) ?></p>
        <p><strong>Téléphone :</strong> <?= htmlspecialchars($utilisateur['telephone']) ?></p>
    </div>

    <!-- Bloc dernière commande -->
    <div class="bloc-commande">
        <h2>Dernière commande</h2>
        <p><strong>Commande n°3</strong></p>
        <p>Passée le 13 août 2025</p>
        <p><strong>Produit :</strong> A</p>
        <p><strong>Quantité :</strong> 4 unités</p>
        <p><strong>Paiement :</strong> MoMo</p>
        <p>
            <strong>Statut :</strong>
            <span class="badge orange">En cours</span>
        </p>
    </div>

    <!-- Bouton Mes commandes -->
    <a href="mes_commandes.php" class="btn-voir-plus">Voir plus</a>

    <!-- Bouton Déconnexion -->
    <a href="deconnexion.php" class="btn-deconnexion">Déconnexion</a>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>

