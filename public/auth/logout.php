<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../helpers.php';
if (session_status()===PHP_SESSION_NONE) session_start();
session_destroy();
redirect('auth/login.php');
 