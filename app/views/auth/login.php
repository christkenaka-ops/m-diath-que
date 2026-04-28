<div class="grid">
  <div class="col-12 card">
    <h1>Connexion</h1>
    <p class="small">Connecte-toi avec un compte utilisateur (admin / bibliothécaire / adhérent).</p>
    <?php if (!empty($error)): ?><div class="msg error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="post">
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Mot de passe</label>
      <input type="password" name="password" required>
      <div class="row" style="margin-top:12px;">
        <button class="btn" type="submit">Se connecter</button>
        <a class="btn" href="<?= Auth::baseUrl() ?>/seed">Créer l’admin (1 fois)</a>
      </div>
    </form>
  </div>
</div>
