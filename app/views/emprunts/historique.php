<div class="grid">
  <div class="col-12 card">
    <div class="row" style="justify-content:space-between;">
      <h1>Historique des emprunts</h1>
      <a class="btn" href="<?= Auth::baseUrl() ?>/adherents">Retour adhérents</a>
    </div>

    <?php if (!$adherent): ?>
      <div class="msg error">Adhérent non sélectionné.</div>
    <?php else: ?>
      <p class="small">Adhérent : <strong><?= htmlspecialchars($adherent['prenom'].' '.$adherent['nom']) ?></strong></p>
      <div style="margin-top:12px; overflow:auto;">
        <table>
          <thead>
            <tr>
              <th>ID</th><th>Document</th><th>Date emprunt</th><th>Retour prévu</th><th>Retour effectif</th><th>Statut</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($hist as $e): ?>
              <tr>
                <td><?= (int)$e['id'] ?></td>
                <td><?= htmlspecialchars($e['document_titre']) ?></td>
                <td><?= htmlspecialchars($e['date_emprunt']) ?></td>
                <td><?= htmlspecialchars($e['date_retour_prevue']) ?></td>
                <td><?= htmlspecialchars($e['date_retour_effective'] ?? '') ?></td>
                <td><?= htmlspecialchars($e['statut']) ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (count($hist) === 0): ?>
              <tr><td colspan="6" class="small">Aucun emprunt.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
