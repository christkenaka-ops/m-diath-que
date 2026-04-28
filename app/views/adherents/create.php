<div class="grid">
  <div class="col-12 card">
    <h1>Ajouter un adhérent</h1>
    <?php if (!empty($error)): ?><div class="msg error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="post">
      <label>Nom *</label>
      <input name="nom" required>
      <label>Prénom *</label>
      <input name="prenom" required>
      <label>Email</label>
      <input name="email" type="email">
      <label>Téléphone</label>
      <input name="telephone">
      <label>Adresse</label>
      <textarea name="adresse" rows="3"></textarea>

      <div class="row" style="margin-top:12px;">
        <button class="btn btn-ok" type="submit">Enregistrer</button>
        <a class="btn" href="<?= Auth::baseUrl() ?>/adherents">Retour</a>
      </div>
    </form>
  </div>
</div>
