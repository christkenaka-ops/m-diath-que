<div class="grid">
  <div class="col-12 card">
    <h1>Ajouter un document</h1>
    <?php if (!empty($error)): ?><div class="msg error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="post">
      <label>Titre *</label>
      <input name="titre" required>

      <label>Auteur</label>
      <input name="auteur">

      <label>Type</label>
      <select name="type">
        <option value="livre">Livre</option>
        <option value="cd">CD</option>
        <option value="dvd">DVD</option>
        <option value="autre">Autre</option>
      </select>

      <label>Année</label>
      <input name="annee" type="number" min="0" max="3000">

      <label><input type="checkbox" name="disponible" checked> Disponible</label>

      <div class="row" style="margin-top:12px;">
        <button class="btn btn-ok" type="submit">Enregistrer</button>
        <a class="btn" href="<?= Auth::baseUrl() ?>/documents">Retour</a>
      </div>
    </form>
  </div>
</div>
