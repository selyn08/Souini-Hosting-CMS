<?php
session_start();
require_once '../includes/db.php';

// Ensure the user is logged in and the request is POST
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true || $_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

// --- Data Validation ---
$id = isset($_POST['id']) ? trim($_POST['id']) : null;
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$body = isset($_POST['body']) ? trim($_POST['body']) : '';

if (empty($title) || empty($body)) {
    die("Error: Title and Body are required.");
}

// --- Determine Action: Create or Update ---
if (!empty($id)) {
    // --- UPDATE ---
    $sql = "UPDATE announcements SET title = ?, body = ? WHERE id = ?";
    $success_code = '2';
} else {
    // --- CREATE ---
    $sql = "INSERT INTO announcements (title, body) VALUES (?, ?)";
    $success_code = '1';
}

// --- Execute Query ---
try {
    $stmt = $pdo->prepare($sql);
    if (!empty($id)) {
        $stmt->execute([$title, $body, $id]);
    } else {
        $stmt->execute([$title, $body]);
    }

    header("Location: announcements.php?success=" . $success_code);
    exit();

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
