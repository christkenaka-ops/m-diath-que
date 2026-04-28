<div class="grid">
  <div class="col-12 card">
    <h1>Tableau de bord</h1>
    <p>Bienvenue, <strong><?= htmlspecialchars($user['nom']) ?></strong> 👋</p>
    <p class="small">Fonctionnalités : authentification, rôles, documents + recherche, adhérents, emprunts/retours, historique par adhérent.</p>
    <div class="row">
      <a class="btn" href="<?= Auth::baseUrl() ?>/documents">📚 Documents</a>
      <?php if (in_array($user['role'], ['admin'], true)): ?>
        <a class="btn" href="<?= Auth::baseUrl() ?>/adherents">👥 Adhérents</a>
      <?php endif; ?>
      <a class="btn" href="<?= Auth::baseUrl() ?>/emprunts">🔁 Emprunts</a>
    </div>
  </div>
</div>
