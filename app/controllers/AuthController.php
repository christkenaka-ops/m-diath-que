<?php
final class AuthController {
  public function login(): void {
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $email = trim($_POST['email'] ?? '');
      $pass  = $_POST['password'] ?? '';

      $user = User::findByEmail($email);
      if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['user'] = ['id'=>$user['id'], 'nom'=>$user['nom'], 'role'=>$user['role']];
        header("Location: " . Auth::baseUrl() . "/dashboard"); exit;
      }
      $error = "Identifiants invalides";
    }
    View::render('auth/login', compact('error'));
  }

  public function logout(): void {
    session_destroy();
    header("Location: " . Auth::baseUrl() . "/login");
    exit;
  }

  // Création d'un admin si aucun admin n'existe (one-shot)
  public function seed(): void {
    $error = null; $ok = null;
    if (User::countAdmins() > 0) {
      $error = "Un admin existe déjà. Supprime cette route /seed si tu veux.";
      View::render('auth/seed', compact('error','ok'));
      return;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $nom = trim($_POST['nom'] ?? '');
      $email = trim($_POST['email'] ?? '');
      $pass = $_POST['password'] ?? '';
      if ($nom === '' || $email === '' || $pass === '') {
        $error = "Tous les champs sont obligatoires.";
      } else {
        try {
          User::create($nom,$email,$pass,'admin');
          $ok = "Admin créé. Tu peux te connecter.";
        } catch (Throwable $e) {
          $error = "Erreur: " . $e->getMessage();
        }
      }
    }
    View::render('auth/seed', compact('error','ok'));
  }
}
