<?php
final class Router {
  public function dispatch(string $route): void {
    // Auth
    if ($route === '/' || $route === '/login') { (new AuthController)->login(); return; }
    if ($route === '/logout') { (new AuthController)->logout(); return; }
    if ($route === '/seed') { (new AuthController)->seed(); return; }

    // Dashboard
    if ($route === '/dashboard') { (new DashboardController)->index(); return; }

    // Documents
    if ($route === '/documents') { (new DocumentsController)->index(); return; }
    if ($route === '/documents/create') { (new DocumentsController)->create(); return; }
    if ($route === '/documents/edit') { (new DocumentsController)->edit(); return; }
    if ($route === '/documents/delete') { (new DocumentsController)->delete(); return; }

    // Adhérents
    if ($route === '/adherents') { (new AdherentsController)->index(); return; }
    if ($route === '/adherents/create') { (new AdherentsController)->create(); return; }
    if ($route === '/adherents/edit') { (new AdherentsController)->edit(); return; }
    if ($route === '/adherents/delete') { (new AdherentsController)->delete(); return; }

    // Emprunts
    if ($route === '/emprunts') { (new EmpruntsController)->index(); return; }
    if ($route === '/emprunts/create') { (new EmpruntsController)->create(); return; }
    if ($route === '/emprunts/retour') { (new EmpruntsController)->retour(); return; }
    if ($route === '/emprunts/historique') { (new EmpruntsController)->historique(); return; }

    http_response_code(404);
    echo "404 - Page introuvable";
  }
}
