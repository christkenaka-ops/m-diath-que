<?php
final class AdherentsController {
  public function index(): void {
    Auth::requireRole(['admin']);
    $adherents = Adherent::all();
    View::render('adherents/index', compact('adherents'));
  }

  public function create(): void {
    Auth::requireRole(['admin']);
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $data = [
        'nom' => trim($_POST['nom'] ?? ''),
        'prenom' => trim($_POST['prenom'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'telephone' => trim($_POST['telephone'] ?? ''),
        'adresse' => trim($_POST['adresse'] ?? ''),
      ];
      if ($data['nom'] === '' || $data['prenom'] === '') {
        $error = "Nom et prénom sont obligatoires.";
      } else {
        Adherent::create($data);
        header("Location: " . Auth::baseUrl() . "/adherents"); exit;
      }
    }
    View::render('adherents/create', compact('error'));
  }

  public function edit(): void {
    Auth::requireRole(['admin']);
    $id = (int)($_GET['id'] ?? 0);
    $adherent = Adherent::find($id);
    if (!$adherent) { http_response_code(404); echo "Adhérent introuvable"; return; }

    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $data = [
        'nom' => trim($_POST['nom'] ?? ''),
        'prenom' => trim($_POST['prenom'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'telephone' => trim($_POST['telephone'] ?? ''),
        'adresse' => trim($_POST['adresse'] ?? ''),
      ];
      if ($data['nom'] === '' || $data['prenom'] === '') {
        $error = "Nom et prénom sont obligatoires.";
      } else {
        Adherent::update($id, $data);
        header("Location: " . Auth::baseUrl() . "/adherents"); exit;
      }
    }
    View::render('adherents/edit', compact('adherent','error'));
  }

  public function delete(): void {
    Auth::requireRole(['admin']);
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) { Adherent::delete($id); }
    header("Location: " . Auth::baseUrl() . "/adherents");
    exit;
  }
}
