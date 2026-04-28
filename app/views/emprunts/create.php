<div class="grid">
  <div class="col-12 card">
    <h1>Enregistrer un emprunt</h1>

    <?php if (!empty($error)): ?><div class="msg error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if (!empty($ok)): ?><div class="msg ok"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

    <form method="post">
      <label>Adhérent</label>
      <select name="adherent_id" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($adherents as $a): ?>
          <option value="<?= (int)$a['id'] ?>"><?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?></option>
        <?php endforeach; ?>
      </select>

      <label>Document</label>
      <select name="document_id" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($documents as $d): ?>
          <?php $label = $d['titre'] . " (" . $d['type'] . ")"; ?>
          <option value="<?= (int)$d['id'] ?>" <?= ((int)$d['disponible']===1)?'':'disabled' ?>>
            <?= htmlspecialchars($label) ?> <?= ((int)$d['disponible']===1) ? '✅' : '⛔ indisponible' ?>
          </option>
        <?php endforeach; ?>
      </select>

      <div class="grid">
        <div class="col-6">
          <label>Date d’emprunt</label>
          <input type="date" name="date_emprunt" value="<?= date('Y-m-d') ?>">
        </div>
        <div class="col-6">
          <label>Date de retour prévue</label>
          <input type="date" name="date_retour_prevue" value="<?= date('Y-m-d', strtotime('+14 days')) ?>">
        </div>
      </div>

      <div class="row" style="margin-top:12px;">
        <button class="btn btn-ok" type="submit">Enregistrer</button>
        <a class="btn" href="<?= Auth::baseUrl() ?>/emprunts">Retour</a>
      </div>
    </form>
  </div>
</div>
