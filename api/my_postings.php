<?php
// api/my_postings.php - a recruiter's own postings, with applicant counts
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruiter') {
    jsonResponse(['error' => 'Only logged-in recruiters can view this'], 403);
}

$collection = getMongoCollection();
$cursor = $collection->find(['recruiter_id' => $_SESSION['user_id']], ['sort' => ['posted_at' => -1]]);

$pdo = getMySQLConnection();
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE job_id = ?");

$postings = [];
foreach ($cursor as $doc) {
    $job = (array) $doc;
    $job['_id'] = (string) $job['_id'];

    $countStmt->execute([$job['_id']]);
    $job['applicant_count'] = (int) $countStmt->fetchColumn();

    $postings[] = $job;
}

jsonResponse(['postings' => $postings]);
