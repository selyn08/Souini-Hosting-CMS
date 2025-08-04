<?php
session_start();
require_once '../includes/db.php';

// --- Configuration ---
$upload_dir = '../assets/images/banners/';
$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
$max_size = 5 * 1024 * 1024; // 5 MB

// --- Security Checks ---
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true || $_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

// --- Form Data ---
$id = isset($_POST['id']) ? trim($_POST['id']) : null;
$title = isset($_POST['title']) ? trim($_POST['title']) : null;
$subtitle = isset($_POST['subtitle']) ? trim($_POST['subtitle']) : null;
$link = isset($_POST['link']) ? trim($_POST['link']) : null;
$sort_order = isset($_POST['sort_order']) ? intval($_POST['sort_order']) : 0;
$current_image = isset($_POST['current_image']) ? $_POST['current_image'] : null;
$image_path = $current_image; // Default to current image

// --- File Upload Handling ---
if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] == UPLOAD_ERR_OK) {
    $file = $_FILES['banner_image'];

    // Validate file type
    if (!in_array($file['type'], $allowed_types)) {
        header("Location: banners.php?error=" . urlencode("Invalid file type. Only JPG, PNG, and GIF are allowed."));
        exit();
    }

    // Validate file size
    if ($file['size'] > $max_size) {
        header("Location: banners.php?error=" . urlencode("File is too large. Maximum size is 5MB."));
        exit();
    }

    // Generate a unique filename
    $filename = uniqid('banner_', true) . '.' . strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $destination = $upload_dir . $filename;

    // Move the file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        // File uploaded successfully, update the image path
        $image_path = 'assets/images/banners/' . $filename;

        // If this is an update, delete the old image
        if ($current_image && file_exists('../' . $current_image)) {
            unlink('../' . $current_image);
        }
    } else {
        header("Location: banners.php?error=" . urlencode("Failed to move uploaded file."));
        exit();
    }
} elseif (empty($id)) {
    // If it's a new banner and no file was uploaded, it's an error.
    header("Location: banners.php?error=" . urlencode("A banner image is required for a new banner."));
    exit();
}

// --- Database Operation ---
if (!empty($id)) {
    // UPDATE
    $sql = "UPDATE banners SET title = ?, subtitle = ?, link = ?, sort_order = ?, image_path = ? WHERE id = ?";
    $params = [$title, $subtitle, $link, $sort_order, $image_path, $id];
    $success_code = '2';
} else {
    // CREATE
    $sql = "INSERT INTO banners (title, subtitle, link, sort_order, image_path) VALUES (?, ?, ?, ?, ?)";
    $params = [$title, $subtitle, $link, $sort_order, $image_path];
    $success_code = '1';
}

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    header("Location: banners.php?success=" . $success_code);
    exit();
} catch (PDOException $e) {
    // If we are here, something went wrong with the DB.
    // If a new file was uploaded, we should delete it to avoid orphaned files.
    if (isset($destination) && file_exists($destination)) {
        unlink($destination);
    }
    die("Database error: " . $e->getMessage());
}
?>
