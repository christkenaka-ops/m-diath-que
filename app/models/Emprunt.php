<?php
final class Emprunt {
  public static function enCours(): array {
    $sql = "SELECT e.*, d.titre AS document_titre, a.nom AS adherent_nom, a.prenom AS adherent_prenom
            FROM emprunts e
            JOIN documents d ON d.id = e.document_id
            JOIN adherents a ON a.id = e.adherent_id
            WHERE e.statut='en_cours'
            ORDER BY e.date_emprunt DESC";
    return Database::pdo()->query($sql)->fetchAll();
  }

  public static function historiqueParAdherent(int $adherentId): array {
    $stmt = Database::pdo()->prepare(
      "SELECT e.*, d.titre AS document_titre
       FROM emprunts e
       JOIN documents d ON d.id = e.document_id
       WHERE e.adherent_id=?
       ORDER BY e.date_emprunt DESC"
    );
    $stmt->execute([$adherentId]);
    return $stmt->fetchAll();
  }

  public static function create(int $adherentId, int $documentId, string $dateEmprunt, string $dateRetourPrevue): void {
    // Vérifier disponibilité
    $doc = Database::pdo()->prepare("SELECT disponible FROM documents WHERE id=?");
    $doc->execute([$documentId]);
    $row = $doc->fetch();
    if (!$row || (int)$row['disponible'] !== 1) {
      throw new RuntimeException("Document indisponible.");
    }

    $pdo = Database::pdo();
    $pdo->beginTransaction();
    try {
      $stmt = $pdo->prepare("INSERT INTO emprunts (adherent_id,document_id,date_emprunt,date_retour_prevue,statut) VALUES (?,?,?,?, 'en_cours')");
      $stmt->execute([$adherentId,$documentId,$dateEmprunt,$dateRetourPrevue]);

      $upd = $pdo->prepare("UPDATE documents SET disponible=0 WHERE id=?");
      $upd->execute([$documentId]);

      $pdo->commit();
    } catch (Throwable $e) {
      $pdo->rollBack();
      throw $e;
    }
  }

  public static function retour(int $empruntId): void {
    $pdo = Database::pdo();
    $pdo->beginTransaction();
    try {
      $stmt = $pdo->prepare("SELECT document_id FROM emprunts WHERE id=? AND statut='en_cours'");
      $stmt->execute([$empruntId]);
      $e = $stmt->fetch();
      if (!$e) { throw new RuntimeException("Emprunt introuvable ou déjà retourné."); }

      $upd1 = $pdo->prepare("UPDATE emprunts SET statut='retourne', date_retour_effective=CURDATE() WHERE id=?");
      $upd1->execute([$empruntId]);

      $upd2 = $pdo->prepare("UPDATE documents SET disponible=1 WHERE id=?");
      $upd2->execute([(int)$e['document_id']]);

      $pdo->commit();
    } catch (Throwable $ex) {
      $pdo->rollBack();
      throw $ex;
    }
  }
}
