<?php
session_start();
require_once '../includes/db.php';

// Ensure the user is logged in and the request is POST
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true || $_SERVER["REQUEST_METHOD"] != "POST") {
    // Redirect or show an error
    header("Location: index.php");
    exit();
}

// --- Data Validation ---
$id = isset($_POST['id']) ? trim($_POST['id']) : null;
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$price = isset($_POST['price']) ? trim($_POST['price']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$features = isset($_POST['features']) ? trim($_POST['features']) : '';

// Basic validation
if (empty($title) || empty($price) || empty($description) || empty($features)) {
    // Ideally, pass an error message back to the form
    die("Error: All fields are required.");
}

// --- Determine Action: Create or Update ---
if (!empty($id)) {
    // --- UPDATE ---
    $sql = "UPDATE hosting_offers SET title = ?, price = ?, description = ?, features = ? WHERE id = ?";
    $success_code = '2'; // 2 for update
} else {
    // --- CREATE ---
    $sql = "INSERT INTO hosting_offers (title, price, description, features) VALUES (?, ?, ?, ?)";
    $success_code = '1'; // 1 for create
}

// --- Execute Query ---
try {
    $stmt = $pdo->prepare($sql);
    if (!empty($id)) {
        $stmt->execute([$title, $price, $description, $features, $id]);
    } else {
        $stmt->execute([$title, $price, $description, $features]);
    }

    // Redirect on success
    header("Location: hosting_offers.php?success=" . $success_code);
    exit();

} catch (PDOException $e) {
    // Handle database errors
    // For a real application, you should log this error instead of showing it
    die("Database error: " . $e->getMessage());
}
?>
