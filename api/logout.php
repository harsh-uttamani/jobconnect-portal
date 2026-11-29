<?php
// api/logout.php - destroys the current session
require_once __DIR__ . '/../config/db.php';

$_SESSION = [];
session_destroy();
jsonResponse(['message' => 'Logged out successfully']);
