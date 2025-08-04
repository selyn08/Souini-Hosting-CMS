<?php
session_start();
require_once '../includes/db.php';

// Ensure the user is logged in
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header("Location: index.php");
    exit();
}

// Get the ID from the URL
$id = isset($_GET['id']) ? trim($_GET['id']) : null;

if (empty($id)) {
    die("Error: No ID specified for deletion.");
}

// Prepare and execute the DELETE statement
$sql = "DELETE FROM hosting_offers WHERE id = ?";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    // Redirect back to the list with a success message
    header("Location: hosting_offers.php?success=3");
    exit();

} catch (PDOException $e) {
    // Handle database errors
    die("Database error: " . $e->getMessage());
}
?>
