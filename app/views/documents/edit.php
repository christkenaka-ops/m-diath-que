<div class="grid">
  <div class="col-12 card">
    <h1>Modifier document #<?= (int)$doc['id'] ?></h1>
    <?php if (!empty($error)): ?><div class="msg error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="post">
      <label>Titre *</label>
      <input name="titre" required value="<?= htmlspecialchars($doc['titre']) ?>">

      <label>Auteur</label>
      <input name="auteur" value="<?= htmlspecialchars($doc['auteur'] ?? '') ?>">

      <label>Type</label>
      <select name="type">
        <?php foreach (['livre'=>'Livre','cd'=>'CD','dvd'=>'DVD','autre'=>'Autre'] as $k=>$v): ?>
          <option value="<?= $k ?>" <?= ($doc['type']===$k)?'selected':'' ?>><?= $v ?></option>
        <?php endforeach; ?>
      </select>

      <label>Année</label>
      <input name="annee" type="number" min="0" max="3000" value="<?= htmlspecialchars($doc['annee'] ?? '') ?>">

      <label><input type="checkbox" name="disponible" <?= ((int)$doc['disponible']===1)?'checked':'' ?>> Disponible</label>

      <div class="row" style="margin-top:12px;">
        <button class="btn btn-ok" type="submit">Mettre à jour</button>
        <a class="btn" href="<?= Auth::baseUrl() ?>/documents">Retour</a>
      </div>
    </form>
  </div>
</div>
