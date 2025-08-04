<?php
session_start();
require_once '../includes/db.php';

// Security check
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header("Location: index.php");
    exit();
}

$id = isset($_GET['id']) ? trim($_GET['id']) : null;

if (empty($id)) {
    die("Error: No ID specified for deletion.");
}

// --- Main Logic ---
try {
    // 1. Fetch the image path BEFORE deleting the record
    $stmt_select = $pdo->prepare("SELECT image_path FROM banners WHERE id = ?");
    $stmt_select->execute([$id]);
    $banner = $stmt_select->fetch();

    if (!$banner) {
        throw new Exception("Banner not found.");
    }
    $image_to_delete = '../' . $banner['image_path'];

    // 2. Delete the database record
    $pdo->beginTransaction();
    $stmt_delete = $pdo->prepare("DELETE FROM banners WHERE id = ?");
    $stmt_delete->execute([$id]);

    // 3. If database deletion was successful, delete the file
    if (file_exists($image_to_delete)) {
        unlink($image_to_delete);
    }

    // 4. Commit the transaction
    $pdo->commit();

    // 5. Redirect
    header("Location: banners.php?success=3");
    exit();

} catch (Exception $e) {
    // If anything fails, roll back the transaction
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    // For a real app, log the error
    die("Error during deletion: " . $e->getMessage());
}
?>
