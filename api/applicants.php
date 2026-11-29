<?php
// api/applicants.php?job_id=<mongo_object_id>
// Recruiter views everyone who applied to one of their postings.
require_once __DIR__ . '/../config/db.php';

use MongoDB\BSON\ObjectId;

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruiter') {
    jsonResponse(['error' => 'Only logged-in recruiters can view this'], 403);
}

$jobId = $_GET['job_id'] ?? '';
if ($jobId === '') {
    jsonResponse(['error' => 'job_id is required'], 400);
}

// Make sure this recruiter actually owns the job before showing applicants.
try {
    $objectId = new ObjectId($jobId);
} catch (Exception $e) {
    jsonResponse(['error' => 'Invalid job id'], 400);
}

$job = getMongoCollection()->findOne(['_id' => $objectId, 'recruiter_id' => $_SESSION['user_id']]);
if (!$job) {
    jsonResponse(['error' => 'Job not found, or it does not belong to you'], 404);
}

$pdo = getMySQLConnection();
$stmt = $pdo->prepare(
    "SELECT a.id, a.status, a.applied_at, u.name, u.email, u.branch, u.cgpa
     FROM applications a
     JOIN users u ON u.id = a.student_id
     WHERE a.job_id = ?
     ORDER BY a.applied_at ASC"
);
$stmt->execute([$jobId]);

jsonResponse(['job_title' => $job['title'], 'applicants' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
