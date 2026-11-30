<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

// Strict admin check
if (($_SESSION['role'] ?? '') !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Access denied. Only admin can add codes.']);
    exit;
}

$allowedLangs = ['c', 'cpp', 'php', 'html'];
$allowedExts  = ['c', 'cpp', 'h', 'php', 'html', 'htm', 'txt'];

$lang = $_POST['lang'] ?? '';
if (!in_array($lang, $allowedLangs, true)) {
    echo json_encode(['success' => false, 'message' => 'Invalid language category.']);
    exit;
}

if (!isset($_FILES['code_file']) || $_FILES['code_file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'Please select a valid code file.']);
    exit;
}

$originalName = basename($_FILES['code_file']['name']);
$ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

if (!in_array($ext, $allowedExts, true)) {
    echo json_encode(['success' => false, 'message' => 'Allowed file types: .c, .cpp, .php, .html, .txt']);
    exit;
}

if ($_FILES['code_file']['size'] > 200 * 1024) {
    echo json_encode(['success' => false, 'message' => 'File must be smaller than 200 KB.']);
    exit;
}

$safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
$targetDir = __DIR__ . '/uploads/' . $lang;

if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}

$destination = $targetDir . '/' . $safeName . '.saved.txt';

if (move_uploaded_file($_FILES['code_file']['tmp_name'], $destination)) {
    echo json_encode(['success' => true, 'message' => "Uploaded '{$safeName}' successfully!"]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save uploaded file.']);
}