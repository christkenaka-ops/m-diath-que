<?php
final class Document {
  public static function all(string $q = ''): array {
    if ($q === '') {
      return Database::pdo()->query("SELECT * FROM documents ORDER BY created_at DESC")->fetchAll();
    }
    $qLike = '%' . $q . '%';
    $stmt = Database::pdo()->prepare("SELECT * FROM documents WHERE titre LIKE ? OR auteur LIKE ? OR type LIKE ? ORDER BY created_at DESC");
    $stmt->execute([$qLike,$qLike,$qLike]);
    return $stmt->fetchAll();
  }

  public static function find(int $id): ?array {
    $stmt = Database::pdo()->prepare("SELECT * FROM documents WHERE id=?");
    $stmt->execute([$id]);
    $d = $stmt->fetch();
    return $d ?: null;
  }

  public static function create(array $data): int {
    $stmt = Database::pdo()->prepare("INSERT INTO documents (titre,auteur,type,annee,disponible) VALUES (?,?,?,?,?)");
    $stmt->execute([
      $data['titre'], $data['auteur'], $data['type'], $data['annee'] ?: null, (int)($data['disponible'] ?? 1)
    ]);
    return (int)Database::pdo()->lastInsertId();
  }

  public static function update(int $id, array $data): void {
    $stmt = Database::pdo()->prepare("UPDATE documents SET titre=?, auteur=?, type=?, annee=?, disponible=? WHERE id=?");
    $stmt->execute([
      $data['titre'], $data['auteur'], $data['type'], $data['annee'] ?: null, (int)($data['disponible'] ?? 1), $id
    ]);
  }

  public static function delete(int $id): void {
    $stmt = Database::pdo()->prepare("DELETE FROM documents WHERE id=?");
    $stmt->execute([$id]);
  }
}
