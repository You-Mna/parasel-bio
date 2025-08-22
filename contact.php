<?php include('includes/header.php'); ?>

<style>
  .form-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 30px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
  }

  .form-container h1 {
    text-align: center;
    color: #001f3f;
    margin-bottom: 30px;
  }

  form {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .row {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
  }

  .row input {
    flex: 1;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
  }

  textarea {
    padding: 12px;
    height: 130px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
    resize: vertical;
  }

  .submit-btn {
    background: #004aad;
    color: #fff;
    padding: 14px;
    border: none;
    border-radius: 6px;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
    width: 160px;
    align-self: flex-start;
  }

  .submit-btn:hover {
    background: #00357f;
  }
</style>

<div class="form-container">
  <h1>Formulaire de Contact</h1>
  <form action="#" method="POST">
    <div class="row">
      <input type="text" name="nom" placeholder="Nom *" required>
      <input type="text" name="prenom" placeholder="Prénom">
    </div>
    <div class="row">
      <input type="email" name="email" placeholder="Email">
      <input type="tel" name="telephone" placeholder="Téléphone *" required>
    </div>
    <textarea name="message" placeholder="Message *" required></textarea>
    <button class="submit-btn" type="submit">Envoyer</button>
  </form>
</div>

<?php include('includes/footer.php'); ?>

