<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

// Destroy session
session_destroy();

// Redirect to home
header("Location: " . BASE_URL . "/index.php");
exit();
