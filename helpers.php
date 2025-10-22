<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function redirect($path) {
  header("Location: " . rtrim(APP_URL, '/') . '/' . ltrim($path, '/'));
  exit;
}
function is_logged_in() { return isset($_SESSION['user']); }
function is_admin() { return is_logged_in() && $_SESSION['user']['role'] === 'admin'; }
function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
