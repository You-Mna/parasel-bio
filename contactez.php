<?php
  $activePage = 'contactez';
  include 'includes/header.php';
?>

<section class="contact-hero">
  <h1>Contactez-nous</h1>
  <p>Des questions au sujet de nos produits ? N’hésitez pas à nous contacter via :</p>
</section>

<section class="contact-tiles">
  <article class="tile tile--phone">
    <div class="tile-icon">📞</div>
    <h3>Téléphone</h3>
    <a class="tile-link" href="tel:+22995656806">+229 01 95 65 68 06</a>
  </article>

  <article class="tile tile--wa">
    <div class="tile-icon">💬</div>
    <h3>WhatsApp</h3>
    <a class="tile-link" href="https://wa.me/22995656806" target="_blank" rel="noopener">+229 95 65 68 06</a>
  </article>
</section>

<div class="card contact-cta">
  Ou à nous laisser un message via notre
  <a class="link" href="contact.php">formulaire de contact</a>.
</div>

<?php include 'includes/footer.php'; ?>

