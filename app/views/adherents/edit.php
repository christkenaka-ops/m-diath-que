<div class="grid">
  <div class="col-12 card">
    <h1>Modifier adhérent #<?= (int)$adherent['id'] ?></h1>
    <?php if (!empty($error)): ?><div class="msg error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="post">
      <label>Nom *</label>
      <input name="nom" required value="<?= htmlspecialchars($adherent['nom']) ?>">
      <label>Prénom *</label>
      <input name="prenom" required value="<?= htmlspecialchars($adherent['prenom']) ?>">
      <label>Email</label>
      <input name="email" type="email" value="<?= htmlspecialchars($adherent['email'] ?? '') ?>">
      <label>Téléphone</label>
      <input name="telephone" value="<?= htmlspecialchars($adherent['telephone'] ?? '') ?>">
      <label>Adresse</label>
      <textarea name="adresse" rows="3"><?= htmlspecialchars($adherent['adresse'] ?? '') ?></textarea>

      <div class="row" style="margin-top:12px;">
        <button class="btn btn-ok" type="submit">Mettre à jour</button>
        <a class="btn" href="<?= Auth::baseUrl() ?>/adherents">Retour</a>
      </div>
    </form>
  </div>
</div>
