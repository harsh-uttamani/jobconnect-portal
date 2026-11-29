<?php
// api/session.php - tells the frontend who (if anyone) is currently logged in
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    jsonResponse(['logged_in' => false]);
}

jsonResponse([
    'logged_in' => true,
    'user_id' => $_SESSION['user_id'],
    'role' => $_SESSION['role'],
    'name' => $_SESSION['name'],
]);
