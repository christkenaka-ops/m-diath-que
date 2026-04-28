<?php $u = Auth::user(); ?>
<div class="grid">
  <div class="col-12 card">
    <div class="row" style="justify-content:space-between;">
      <h1>Documents</h1>
      <?php if (in_array($u['role'], ['admin','bibliothecaire'], true)): ?>
        <a class="btn" href="<?= Auth::baseUrl() ?>/documents/create">+ Ajouter</a>
      <?php endif; ?>
    </div>

    <form class="row" method="get" action="<?= Auth::baseUrl() ?>/documents">
      <input style="flex:1; min-width:240px;" name="q" placeholder="Rechercher (titre, auteur, type)" value="<?= htmlspecialchars($q) ?>">
      <button class="btn" type="submit">Rechercher</button>
      <a class="btn" href="<?= Auth::baseUrl() ?>/documents">Réinitialiser</a>
    </form>

    <div style="margin-top:12px; overflow:auto;">
      <table>
        <thead>
          <tr>
            <th>ID</th><th>Titre</th><th>Auteur</th><th>Type</th><th>Année</th><th>Dispo</th>
            <?php if (in_array($u['role'], ['admin','bibliothecaire'], true)): ?><th>Actions</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($docs as $d): ?>
            <tr>
              <td><?= (int)$d['id'] ?></td>
              <td><?= htmlspecialchars($d['titre']) ?></td>
              <td><?= htmlspecialchars($d['auteur'] ?? '') ?></td>
              <td><?= htmlspecialchars($d['type']) ?></td>
              <td><?= htmlspecialchars($d['annee'] ?? '') ?></td>
              <td><?= ((int)$d['disponible'] === 1) ? "✅" : "⛔" ?></td>
              <?php if (in_array($u['role'], ['admin','bibliothecaire'], true)): ?>
              <td class="row">
                <a class="btn" href="<?= Auth::baseUrl() ?>/documents/edit?id=<?= (int)$d['id'] ?>">Modifier</a>
                <a class="btn btn-danger" href="<?= Auth::baseUrl() ?>/documents/delete?id=<?= (int)$d['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
              </td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
          <?php if (count($docs) === 0): ?>
            <tr><td colspan="7" class="small">Aucun document.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
