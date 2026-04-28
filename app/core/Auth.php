<?php
final class Auth {
  public static function user(): ?array {
    return $_SESSION['user'] ?? null;
  }

  public static function check(): void {
    if (!self::user()) {
      header("Location: " . self::baseUrl() . "/login");
      exit;
    }
  }

  public static function requireRole(array $roles): void {
    self::check();
    $role = self::user()['role'] ?? '';
    if (!in_array($role, $roles, true)) {
      http_response_code(403);
      echo "403 - Accès refusé";
      exit;
    }
  }

  public static function baseUrl(): string {
    $cfg = require __DIR__ . '/../config/config.php';
    return rtrim($cfg['base_url'], '/');
  }
}
