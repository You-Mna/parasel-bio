<?php include('includes/header.php'); ?>

<style>
  .mes-commandes-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 25px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
  }

  .mes-commandes-container h1 {
    text-align: center;
    color: #001f3f;
    margin-bottom: 30px;
  }

  .commande {
    background: #f4f4f4;
    border-left: 5px solid #001f3f;
    padding: 20px;
    margin-bottom: 20px;
    position: relative;
    border-radius: 6px;
  }

  .commande p {
    margin: 5px 0;
  }

  .badge {
    position: absolute;
    right: 20px;
    top: 20px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: bold;
    color: white;
  }

  .badge.en-cours { background-color: #f0ad4e; }
  .badge.livree { background-color: #5cb85c; }
  .badge.annulee { background-color: #d9534f; }
</style>

<div class="mes-commandes-container">
  <h1>Mes Commandes</h1>

  <div class="commande">
    <p><strong>Commande n°3</strong></p>
    <p>Passée le 13 août 2025</p>
    <p>Produit A</p>
    <p>Quantité : 2 unités</p>
    <p>Mode de paiement : MoMo</p>
    <div class="badge en-cours">En cours</div>
  </div>

  <div class="commande">
    <p><strong>Commande n°2</strong></p>
    <p>Passée le 12 août 2025</p>
    <p>Produit A</p>
    <p>Quantité : 7 unités</p>
    <p>Mode de paiement : Espèces</p>
    <div class="badge livree">Livrée</div>
  </div>

  <div class="commande">
    <p><strong>Commande n°1</strong></p>
    <p>Passée le 10 août 2025</p>
    <p>Produit B</p>
    <p>Quantité : 5 unités</p>
    <p>Mode de paiement : Espèces</p>
    <div class="badge annulee">Annulée</div>
  </div>
</div>

<?php include('includes/footer.php'); ?>

