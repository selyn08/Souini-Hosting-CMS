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
$tld = isset($_POST['tld']) ? trim($_POST['tld']) : '';
$price = isset($_POST['price']) ? trim($_POST['price']) : '';

// Basic validation
if (empty($tld) || empty($price)) {
    die("Error: TLD and Price are required.");
}

// --- Determine Action: Create or Update ---
if (!empty($id)) {
    // --- UPDATE ---
    $sql = "UPDATE domain_offers SET tld = ?, price = ? WHERE id = ?";
    $success_code = '2'; // 2 for update
} else {
    // --- CREATE ---
    $sql = "INSERT INTO domain_offers (tld, price) VALUES (?, ?)";
    $success_code = '1'; // 1 for create
}

// --- Execute Query ---
try {
    $stmt = $pdo->prepare($sql);
    if (!empty($id)) {
        $stmt->execute([$tld, $price, $id]);
    } else {
        $stmt->execute([$tld, $price]);
    }

    // Redirect on success
    header("Location: domain_offers.php?success=" . $success_code);
    exit();

} catch (PDOException $e) {
    // Handle database errors
    die("Database error: " . $e->getMessage());
}
?>
