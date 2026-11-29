<?php
// api/register.php - creates a student or recruiter account
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Only POST is allowed'], 405);
}

$input = getJsonInput();
$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';
$role = $input['role'] ?? '';

if ($name === '' || $email === '' || $password === '' || !in_array($role, ['student', 'recruiter'])) {
    jsonResponse(['error' => 'Name, email, password and a valid role are required'], 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['error' => 'Enter a valid email address'], 400);
}

if (strlen($password) < 6) {
    jsonResponse(['error' => 'Password must be at least 6 characters'], 400);
}

$pdo = getMySQLConnection();

$check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$check->execute([$email]);
if ($check->fetch()) {
    jsonResponse(['error' => 'An account with this email already exists'], 409);
}

$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

if ($role === 'student') {
    $branch = trim($input['branch'] ?? '');
    $cgpa = $input['cgpa'] ?? null;
    $stmt = $pdo->prepare(
        "INSERT INTO users (name, email, password, role, branch, cgpa) VALUES (?, ?, ?, 'student', ?, ?)"
    );
    $stmt->execute([$name, $email, $hashedPassword, $branch ?: null, $cgpa ?: null]);
} else {
    $companyName = trim($input['company_name'] ?? '');
    if ($companyName === '') {
        jsonResponse(['error' => 'Company name is required for recruiter accounts'], 400);
    }
    $stmt = $pdo->prepare(
        "INSERT INTO users (name, email, password, role, company_name) VALUES (?, ?, ?, 'recruiter', ?)"
    );
    $stmt->execute([$name, $email, $hashedPassword, $companyName]);
}

jsonResponse(['message' => 'Account created successfully. You can now log in.']);
