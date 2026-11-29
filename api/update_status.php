<?php
// api/update_status.php - recruiter marks an applicant as shortlisted/rejected/selected
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Only POST is allowed'], 405);
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruiter') {
    jsonResponse(['error' => 'Only logged-in recruiters can do this'], 403);
}

$input = getJsonInput();
$applicationId = $input['application_id'] ?? null;
$status = $input['status'] ?? '';

$allowedStatuses = ['applied', 'shortlisted', 'rejected', 'selected'];
if (!$applicationId || !in_array($status, $allowedStatuses)) {
    jsonResponse(['error' => 'A valid application_id and status are required'], 400);
}

$pdo = getMySQLConnection();

// Confirm the application belongs to a job posted by this recruiter,
// so one recruiter can't edit another recruiter's applicants.
$stmt = $pdo->prepare("SELECT job_id FROM applications WHERE id = ?");
$stmt->execute([$applicationId]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    jsonResponse(['error' => 'Application not found'], 404);
}

$job = getMongoCollection()->findOne([
    '_id' => new MongoDB\BSON\ObjectId($row['job_id']),
    'recruiter_id' => $_SESSION['user_id'],
]);
if (!$job) {
    jsonResponse(['error' => 'You do not own the job this application belongs to'], 403);
}

$update = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
$update->execute([$status, $applicationId]);

jsonResponse(['message' => 'Status updated to ' . $status]);
