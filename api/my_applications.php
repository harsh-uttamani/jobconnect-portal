<?php
// api/my_applications.php - a student's own application list + status
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    jsonResponse(['error' => 'Only logged-in students can view this'], 403);
}

$pdo = getMySQLConnection();
$stmt = $pdo->prepare(
    "SELECT id, job_id, job_title, company_name, status, applied_at
     FROM applications WHERE student_id = ? ORDER BY applied_at DESC"
);
$stmt->execute([$_SESSION['user_id']]);

jsonResponse(['applications' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
