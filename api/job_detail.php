<?php
// api/job_detail.php?id=<mongo_object_id>
require_once __DIR__ . '/../config/db.php';

use MongoDB\BSON\ObjectId;

$id = $_GET['id'] ?? '';
if ($id === '') {
    jsonResponse(['error' => 'Job id is required'], 400);
}

try {
    $objectId = new ObjectId($id);
} catch (Exception $e) {
    jsonResponse(['error' => 'Invalid job id'], 400);
}

$collection = getMongoCollection();
$doc = $collection->findOne(['_id' => $objectId]);

if (!$doc) {
    jsonResponse(['error' => 'Job not found'], 404);
}

$job = (array) $doc;
$job['_id'] = (string) $job['_id'];
jsonResponse(['job' => $job]);
