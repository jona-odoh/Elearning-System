<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user'])) { 
  require_once __DIR__ . '/../helpers.php';
  redirect('auth/login.php'); 
}
