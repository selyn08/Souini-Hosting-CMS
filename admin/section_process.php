<?php
session_start();
require_once '../includes/db.php';

// --- Configuration ---
$upload_dir = '../assets/images/sections/';
$allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$max_size = 5 * 1024 * 1024; // 5 MB

// --- Security & Setup ---
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true || $_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

// Create the upload directory if it doesn't exist
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// --- Form Data ---
$id = isset($_POST['id']) ? trim($_POST['id']) : null;
$title = isset($_POST['title']) ? trim($_POST['title']) : null;
$text = isset($_POST['text']) ? trim($_POST['text']) : null;
$button_text = isset($_POST['button_text']) ? trim($_POST['button_text']) : null;
$button_link = isset($_POST['button_link']) ? trim($_POST['button_link']) : null;
$current_image = isset($_POST['current_image']) ? $_POST['current_image'] : null;
$background_image = $current_image; // Default to current image

if (empty($id)) {
    die("No section ID provided for update.");
}

// --- File Upload Handling ---
if (isset($_FILES['background_image']) && $_FILES['background_image']['error'] == UPLOAD_ERR_OK) {
    $file = $_FILES['background_image'];

    if (!in_array($file['type'], $allowed_types) || $file['size'] > $max_size) {
        header("Location: sections.php?error=" . urlencode("Invalid file type or size."));
        exit();
    }

    $filename = uniqid('section_', true) . '.' . strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $destination = $upload_dir . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        $background_image = 'assets/images/sections/' . $filename;
        if ($current_image && file_exists('../' . $current_image)) {
            unlink('../' . $current_image);
        }
    } else {
        header("Location: sections.php?error=" . urlencode("Failed to move uploaded file."));
        exit();
    }
}

// --- Database Operation (UPDATE only) ---
$sql = "UPDATE sections SET title = ?, text = ?, button_text = ?, button_link = ?, background_image = ? WHERE id = ?";
$params = [$title, $text, $button_text, $button_link, $background_image, $id];

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    header("Location: sections.php?success=1");
    exit();
} catch (PDOException $e) {
    if (isset($destination) && file_exists($destination)) {
        unlink($destination);
    }
    die("Database error: " . $e->getMessage());
}
?>
