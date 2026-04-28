<div class="grid">
  <div class="col-12 card">
    <h1>Création admin (one-shot)</h1>
    <p class="small">Cette page sert uniquement à créer le 1er compte admin. Ensuite, supprime/renomme la route <code>/seed</code>.</p>

    <?php if (!empty($error)): ?><div class="msg error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if (!empty($ok)): ?><div class="msg ok"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

    <form method="post">
      <label>Nom</label>
      <input name="nom" required>
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Mot de passe</label>
      <input type="password" name="password" required>
      <div class="row" style="margin-top:12px;">
        <button class="btn btn-ok" type="submit">Créer admin</button>
        <a class="btn" href="<?= Auth::baseUrl() ?>/login">Retour login</a>
      </div>
    </form>
  </div>
</div>
