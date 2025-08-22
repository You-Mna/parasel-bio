<?php
  if (session_status() === PHP_SESSION_NONE) session_start();

  // Définis $activePage AVANT d'inclure ce header dans chaque page (ex: $activePage = 'accueil';)
  $activePage = $activePage ?? '';

  // Utilisateur connecté ?
  $isLoggedIn = !empty($_SESSION['user']);

  // Lien CSS avec anti-cache (ajuste si nécessaire selon ton arborescence)
  $css_url = 'assets/css/style.css?v=' . (file_exists(__DIR__ . '/assets/css/style.css') ? filemtime(__DIR__ . '/assets/css/style.css') : time());
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Parasel-Bio<?= $activePage ? ' — ' . htmlspecialchars(ucfirst($activePage)) : '' ?></title>

  <!-- Styles -->
  <link rel="stylesheet" href="<?= htmlspecialchars($css_url) ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

  <meta name="theme-color" content="#1C3B2A">
</head>
<body>
  <div class="layout">
    <!-- ================= Sidebar / Header latéral ================= -->
    <aside class="sidebar">
      <!-- Logo + séparateur stylé -->
      <div class="brand">
        <a href="index.php" class="brand-logo" aria-label="Parasel-Bio">
          <!-- Chemin confirmé -->
          <img src="assets/images/logoo.jpg" alt="Logo Parasel-Bio">
        </a>
        <div class="brand-sep" aria-hidden="true"></div>
      </div>

      <!-- Navigation principale (haut) -->
      <nav class="nav-top" aria-label="Navigation principale">
        <a class="nav-link <?= $activePage==='accueil' ? 'active' : '' ?>" href="index.php">
          <i class="fa-solid fa-house" aria-hidden="true"></i><span>Accueil</span>
        </a>
        <a class="nav-link <?= $activePage==='conseils' ? 'active' : '' ?>" href="conseils.php">
          <i class="fa-solid fa-lightbulb" aria-hidden="true"></i><span>Conseils</span>
        </a>
        <a class="nav-link <?= $activePage==='produits' ? 'active' : '' ?>" href="produits.php">
          <i class="fa-solid fa-box-open" aria-hidden="true"></i><span>Produits</span>
        </a>
        <a class="nav-link <?= $activePage==='commandes' ? 'active' : '' ?>" href="commandes.php">
          <i class="fa-solid fa-receipt" aria-hidden="true"></i><span>Mes Commandes</span>
        </a>
        <a class="nav-link <?= $activePage==='contact' ? 'active' : '' ?>" href="contact.php">
          <i class="fa-solid fa-envelope-open-text" aria-hidden="true"></i><span>Formulaire de Contact</span>
        </a>
        <a class="nav-link <?= $activePage==='contactez' ? 'active' : '' ?>" href="contactez.php">
          <i class="fa-solid fa-phone" aria-hidden="true"></i><span>Contactez-Nous</span>
        </a>
      </nav>

      <!-- Espace pour pousser la section du bas -->
      <div class="spacer" aria-hidden="true"></div>

      <!-- Navigation secondaire (bas) : Espace / S'authentifier -->
      <nav class="nav-bottom" aria-label="Espace utilisateur">
        <?php if ($isLoggedIn): ?>
          <a class="nav-link <?= $activePage==='espace' ? 'active' : '' ?>" href="espace.php">
            <i class="fa-solid fa-user" aria-hidden="true"></i><span>Espace</span>
          </a>
        <?php else: ?>
          <a class="nav-link <?= $activePage==='espace' ? 'active' : '' ?>" href="espace.php">
            <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i><span>S’authentifier</span>
          </a>
        <?php endif; ?>
      </nav>
    </aside>

    <!-- ================= Contenu ================= -->
    <main class="content">
      <div class="topbar"></div>
      <div class="container">

