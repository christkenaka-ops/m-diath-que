<?php
final class DashboardController {
  public function index(): void {
    Auth::check();
    $user = Auth::user();
    View::render('dashboard/index', compact('user'));
  }
}
