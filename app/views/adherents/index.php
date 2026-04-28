<div class="grid">
  <div class="col-12 card">
    <div class="row" style="justify-content:space-between;">
      <h1>Adhérents</h1>
      <a class="btn" href="<?= Auth::baseUrl() ?>/adherents/create">+ Ajouter</a>
    </div>

    <div style="margin-top:12px; overflow:auto;">
      <table>
        <thead>
          <tr>
            <th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Téléphone</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($adherents as $a): ?>
            <tr>
              <td><?= (int)$a['id'] ?></td>
              <td><?= htmlspecialchars($a['nom']) ?></td>
              <td><?= htmlspecialchars($a['prenom']) ?></td>
              <td><?= htmlspecialchars($a['email'] ?? '') ?></td>
              <td><?= htmlspecialchars($a['telephone'] ?? '') ?></td>
              <td class="row">
                <a class="btn" href="<?= Auth::baseUrl() ?>/emprunts/historique?adherent_id=<?= (int)$a['id'] ?>">Historique</a>
                <a class="btn" href="<?= Auth::baseUrl() ?>/adherents/edit?id=<?= (int)$a['id'] ?>">Modifier</a>
                <a class="btn btn-danger" href="<?= Auth::baseUrl() ?>/adherents/delete?id=<?= (int)$a['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (count($adherents) === 0): ?>
            <tr><td colspan="6" class="small">Aucun adhérent.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
