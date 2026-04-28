<?php
final class EmpruntsController {
  public function index(): void {
    Auth::requireRole(['admin','bibliothecaire','adherent']);
    $user = Auth::user();
    $enCours = Emprunt::enCours();
    View::render('emprunts/index', compact('enCours','user'));
  }

  public function create(): void {
    Auth::requireRole(['admin','bibliothecaire']);
    $error = null; $ok = null;

    $adherents = Adherent::all();
    $documents = Document::all('');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      try {
        $adherentId = (int)($_POST['adherent_id'] ?? 0);
        $documentId = (int)($_POST['document_id'] ?? 0);
        $dateEmprunt = $_POST['date_emprunt'] ?? date('Y-m-d');
        $dateRetourPrevue = $_POST['date_retour_prevue'] ?? date('Y-m-d', strtotime('+14 days'));
        Emprunt::create($adherentId,$documentId,$dateEmprunt,$dateRetourPrevue);
        $ok = "Emprunt enregistré.";
      } catch (Throwable $e) {
        $error = $e->getMessage();
      }
    }

    View::render('emprunts/create', compact('adherents','documents','error','ok'));
  }

  public function retour(): void {
    Auth::requireRole(['admin','bibliothecaire']);
    $id = (int)($_GET['id'] ?? 0);
    try {
      if ($id > 0) { Emprunt::retour($id); }
    } catch (Throwable $e) {
      // On renvoie un message via querystring simple
      header("Location: " . Auth::baseUrl() . "/emprunts?err=" . urlencode($e->getMessage()));
      exit;
    }
    header("Location: " . Auth::baseUrl() . "/emprunts");
    exit;
  }

  public function historique(): void {
    Auth::requireRole(['admin','bibliothecaire']);
    $adherentId = (int)($_GET['adherent_id'] ?? 0);
    $adherent = $adherentId ? Adherent::find($adherentId) : null;
    $hist = $adherent ? Emprunt::historiqueParAdherent($adherentId) : [];
    View::render('emprunts/historique', compact('adherent','hist'));
  }
}
