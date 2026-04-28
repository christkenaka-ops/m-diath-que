<?php
declare(strict_types=1);
session_start();

require __DIR__ . '/../app/core/Database.php';

// Autoload simple
spl_autoload_register(function(string $class): void {
  $paths = [
    __DIR__ . '/../app/core/' . $class . '.php',
    __DIR__ . '/../app/models/' . $class . '.php',
    __DIR__ . '/../app/controllers/' . $class . '.php',
  ];
  foreach ($paths as $p) {
    if (file_exists($p)) { require $p; return; }
  }
});

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

// Base URL depuis config
$cfg = require __DIR__ . '/../app/config/config.php';
$base = rtrim($cfg['base_url'], '/');

$route = $uri;
if ($base !== '' && str_starts_with($route, $base)) {
  $route = substr($route, strlen($base));
}
$route = $route === '' ? '/' : $route;

$router = new Router();
$router->dispatch($route);
