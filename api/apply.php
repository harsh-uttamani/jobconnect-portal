<?php
// api/apply.php - a student applies to a job posting.
// Writes to MySQL (structured relationship: student <-> job), while the
// job's own details stay in MongoDB. job_id links the two.
require_once __DIR__ . '/../config/db.php';

use MongoDB\BSON\ObjectId;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Only POST is allowed'], 405);
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    jsonResponse(['error' => 'Only logged-in students can apply'], 403);
}

$input = getJsonInput();
$jobId = trim($input['job_id'] ?? '');

if ($jobId === '') {
    jsonResponse(['error' => 'Job id is required'], 400);
}

// Look up the job in MongoDB so we can copy its title/company into MySQL
// (denormalized on purpose, so the student's "My Applications" list is a
// single fast query instead of one MySQL query + N Mongo lookups).
try {
    $objectId = new ObjectId($jobId);
} catch (Exception $e) {
    jsonResponse(['error' => 'Invalid job id'], 400);
}

$job = getMongoCollection()->findOne(['_id' => $objectId]);
if (!$job) {
    jsonResponse(['error' => 'Job not found'], 404);
}

$pdo = getMySQLConnection();

$existing = $pdo->prepare("SELECT id FROM applications WHERE student_id = ? AND job_id = ?");
$existing->execute([$_SESSION['user_id'], $jobId]);
if ($existing->fetch()) {
    jsonResponse(['error' => 'You have already applied to this job'], 409);
}

$stmt = $pdo->prepare(
    "INSERT INTO applications (student_id, job_id, job_title, company_name) VALUES (?, ?, ?, ?)"
);
$stmt->execute([$_SESSION['user_id'], $jobId, $job['title'], $job['company_name'] ?? '']);

jsonResponse(['message' => 'Application submitted successfully']);
