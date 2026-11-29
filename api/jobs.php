<?php
// api/jobs.php
// GET  -> list job postings, optionally filtered by skill / branch / keyword
// POST -> create a new job posting (recruiters only)
require_once __DIR__ . '/../config/db.php';

use MongoDB\BSON\ObjectId;

$collection = getMongoCollection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $filter = ['status' => 'open'];

    if (!empty($_GET['skill'])) {
        $filter['skills'] = $_GET['skill']; // matches if the skill is in the array
    }
    if (!empty($_GET['branch'])) {
        $filter['eligible_branches'] = $_GET['branch'];
    }
    if (!empty($_GET['keyword'])) {
        $filter['title'] = ['$regex' => preg_quote($_GET['keyword']), '$options' => 'i'];
    }

    $cursor = $collection->find($filter, ['sort' => ['posted_at' => -1]]);

    $jobs = [];
    foreach ($cursor as $doc) {
        $job = (array) $doc;
        $job['_id'] = (string) $job['_id']; // ObjectId isn't valid JSON on its own
        $jobs[] = $job;
    }

    jsonResponse(['jobs' => $jobs]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'recruiter') {
        jsonResponse(['error' => 'Only logged-in recruiters can post jobs'], 403);
    }

    $input = getJsonInput();
    $title = trim($input['title'] ?? '');
    $description = trim($input['description'] ?? '');
    $deadline = trim($input['deadline'] ?? '');

    if ($title === '' || $description === '' || $deadline === '') {
        jsonResponse(['error' => 'Title, description and deadline are required'], 400);
    }

    // Build the document from whatever optional fields were sent - this is
    // exactly the flexibility MongoDB gives us: no fixed column list.
    $doc = [
        'title' => $title,
        'company_name' => $input['company_name'] ?? '',
        'recruiter_id' => $_SESSION['user_id'],
        'type' => $input['type'] ?? 'job',
        'description' => $description,
        'skills' => $input['skills'] ?? [],
        'eligible_branches' => $input['eligible_branches'] ?? [],
        'min_cgpa' => isset($input['min_cgpa']) ? (float) $input['min_cgpa'] : null,
        'stipend' => $input['stipend'] ?? null,
        'duration' => $input['duration'] ?? null,
        'rounds' => $input['rounds'] ?? [],
        'deadline' => $deadline,
        'posted_at' => new MongoDB\BSON\UTCDateTime(),
        'status' => 'open',
    ];

    $result = $collection->insertOne($doc);
    jsonResponse(['message' => 'Job posted successfully', 'id' => (string) $result->getInsertedId()]);
}

jsonResponse(['error' => 'Method not allowed'], 405);
