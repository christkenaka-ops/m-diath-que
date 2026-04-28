<?php $base = Auth::baseUrl(); $u = Auth::user(); ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Médiathèque</title>
  <link rel="stylesheet" href="<?= $base ?>/assets/style.css">
</head>
<body>
  <div class="nav">
    <div class="brand"><a href="<?= $base ?>/dashboard">📚 Médiathèque</a></div>
    <?php if ($u): ?>
      <span class="badge">Connecté : <?= htmlspecialchars($u['nom']) ?> (<?= htmlspecialchars($u['role']) ?>)</span>
      <a href="<?= $base ?>/documents">Documents</a>
      <?php if (in_array($u['role'], ['admin'], true)): ?>
        <a href="<?= $base ?>/adherents">Adhérents</a>
      <?php endif; ?>
      <a href="<?= $base ?>/emprunts">Emprunts</a>
      <?php if (in_array($u['role'], ['admin','bibliothecaire'], true)): ?>
        <a href="<?= $base ?>/emprunts/create">+ Emprunt</a>
      <?php endif; ?>
      <a class="btn btn-danger" href="<?= $base ?>/logout">Déconnexion</a>
    <?php else: ?>
      <a href="<?= $base ?>/login">Connexion</a>
      <a href="<?= $base ?>/seed" class="small">Créer admin (1x)</a>
    <?php endif; ?>
  </div>
  <div class="container">
