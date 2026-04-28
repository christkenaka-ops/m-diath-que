<?php
final class Adherent {
  public static function all(): array {
    return Database::pdo()->query("SELECT * FROM adherents ORDER BY created_at DESC")->fetchAll();
  }

  public static function find(int $id): ?array {
    $stmt = Database::pdo()->prepare("SELECT * FROM adherents WHERE id=?");
    $stmt->execute([$id]);
    $a = $stmt->fetch();
    return $a ?: null;
  }

  public static function create(array $data): int {
    $stmt = Database::pdo()->prepare("INSERT INTO adherents (nom,prenom,email,telephone,adresse) VALUES (?,?,?,?,?)");
    $stmt->execute([$data['nom'],$data['prenom'],$data['email'] ?: null,$data['telephone'] ?: null,$data['adresse'] ?: null]);
    return (int)Database::pdo()->lastInsertId();
  }

  public static function update(int $id, array $data): void {
    $stmt = Database::pdo()->prepare("UPDATE adherents SET nom=?, prenom=?, email=?, telephone=?, adresse=? WHERE id=?");
    $stmt->execute([$data['nom'],$data['prenom'],$data['email'] ?: null,$data['telephone'] ?: null,$data['adresse'] ?: null,$id]);
  }

  public static function delete(int $id): void {
    $stmt = Database::pdo()->prepare("DELETE FROM adherents WHERE id=?");
    $stmt->execute([$id]);
  }
}
