<?php $err = trim($_GET['err'] ?? ''); ?>
<div class="grid">
  <div class="col-12 card">
    <div class="row" style="justify-content:space-between;">
      <h1>Emprunts en cours</h1>
      <?php if (in_array($user['role'], ['admin','bibliothecaire'], true)): ?>
        <a class="btn" href="<?= Auth::baseUrl() ?>/emprunts/create">+ Enregistrer un emprunt</a>
      <?php endif; ?>
    </div>

    <?php if ($err !== ''): ?><div class="msg error"><?= htmlspecialchars($err) ?></div><?php endif; ?>

    <div style="margin-top:12px; overflow:auto;">
      <table>
        <thead>
          <tr>
            <th>ID</th><th>Adhérent</th><th>Document</th><th>Date emprunt</th><th>Retour prévu</th>
            <?php if (in_array($user['role'], ['admin','bibliothecaire'], true)): ?><th>Action</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($enCours as $e): ?>
            <tr>
              <td><?= (int)$e['id'] ?></td>
              <td><?= htmlspecialchars($e['adherent_prenom'] . ' ' . $e['adherent_nom']) ?></td>
              <td><?= htmlspecialchars($e['document_titre']) ?></td>
              <td><?= htmlspecialchars($e['date_emprunt']) ?></td>
              <td><?= htmlspecialchars($e['date_retour_prevue']) ?></td>
              <?php if (in_array($user['role'], ['admin','bibliothecaire'], true)): ?>
                <td><a class="btn btn-ok" href="<?= Auth::baseUrl() ?>/emprunts/retour?id=<?= (int)$e['id'] ?>" onclick="return confirm('Enregistrer le retour ?')">Retour</a></td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
          <?php if (count($enCours) === 0): ?>
            <tr><td colspan="6" class="small">Aucun emprunt en cours.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
