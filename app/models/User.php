<?php
final class User {
  public static function findByEmail(string $email): ?array {
    $stmt = Database::pdo()->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    return $u ?: null;
  }

  public static function countAdmins(): int {
    $stmt = Database::pdo()->query("SELECT COUNT(*) AS c FROM users WHERE role='admin'");
    return (int)($stmt->fetch()['c'] ?? 0);
  }

  public static function create(string $nom, string $email, string $password, string $role): int {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = Database::pdo()->prepare("INSERT INTO users (nom,email,password_hash,role) VALUES (?,?,?,?)");
    $stmt->execute([$nom,$email,$hash,$role]);
    return (int)Database::pdo()->lastInsertId();
  }
}
