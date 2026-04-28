<?php
final class DocumentsController {
  public function index(): void {
    Auth::check();
    $q = trim($_GET['q'] ?? '');
    $docs = Document::all($q);

    // Adhérent : consultation uniquement
    View::render('documents/index', compact('docs','q'));
  }

  public function create(): void {
    Auth::requireRole(['admin','bibliothecaire']);
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $data = [
        'titre' => trim($_POST['titre'] ?? ''),
        'auteur' => trim($_POST['auteur'] ?? ''),
        'type' => $_POST['type'] ?? 'livre',
        'annee' => trim($_POST['annee'] ?? ''),
        'disponible' => isset($_POST['disponible']) ? 1 : 0
      ];
      if ($data['titre'] === '') {
        $error = "Le titre est obligatoire.";
      } else {
        Document::create($data);
        header("Location: " . Auth::baseUrl() . "/documents"); exit;
      }
    }
    View::render('documents/create', compact('error'));
  }

  public function edit(): void {
    Auth::requireRole(['admin','bibliothecaire']);
    $id = (int)($_GET['id'] ?? 0);
    $doc = Document::find($id);
    if (!$doc) { http_response_code(404); echo "Document introuvable"; return; }

    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $data = [
        'titre' => trim($_POST['titre'] ?? ''),
        'auteur' => trim($_POST['auteur'] ?? ''),
        'type' => $_POST['type'] ?? 'livre',
        'annee' => trim($_POST['annee'] ?? ''),
        'disponible' => isset($_POST['disponible']) ? 1 : 0
      ];
      if ($data['titre'] === '') {
        $error = "Le titre est obligatoire.";
      } else {
        Document::update($id, $data);
        header("Location: " . Auth::baseUrl() . "/documents"); exit;
      }
    }
    View::render('documents/edit', compact('doc','error'));
  }

  public function delete(): void {
    Auth::requireRole(['admin','bibliothecaire']);
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) { Document::delete($id); }
    header("Location: " . Auth::baseUrl() . "/documents");
    exit;
  }
}
