<?php
// --- ONE-TIME ADMIN SETUP SCRIPT ---
// Run this script once to create your first admin user.
// !! IMPORTANT: DELETE THIS FILE IMMEDIATELY AFTER USE FOR SECURITY REASONS !!

require_once 'includes/db.php';

// --- Configuration ---
$admin_username = 'admin';
$admin_password = 'password'; // You should change this after your first login.

echo "<h1>Admin User Setup</h1>";

// Check if admin user already exists
$sql_check = "SELECT id FROM admins WHERE username = :username";
if ($stmt_check = $pdo->prepare($sql_check)) {
    $stmt_check->bindParam(':username', $admin_username, PDO::PARAM_STR);
    $stmt_check->execute();
    if ($stmt_check->rowCount() > 0) {
        die("<p style='color: red;'>Error: An admin user with the username '<strong>" . htmlspecialchars($admin_username) . "</strong>' already exists.</p><p>Please delete this file.</p>");
    }
    unset($stmt_check);
}

// Hash the password
$hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

// Prepare an insert statement
$sql = "INSERT INTO admins (username, password) VALUES (:username, :password)";

if ($stmt = $pdo->prepare($sql)) {
    // Bind variables to the prepared statement as parameters
    $stmt->bindParam(':username', $admin_username, PDO::PARAM_STR);
    $stmt->bindParam(':password', $hashed_password, PDO::PARAM_STR);

    // Attempt to execute the prepared statement
    if ($stmt->execute()) {
        echo "<p style='color: green;'>Admin user '<strong>" . htmlspecialchars($admin_username) . "</strong>' created successfully.</p>";
        echo "<p><strong>Username:</strong> " . htmlspecialchars($admin_username) . "</p>";
        echo "<p><strong>Password:</strong> " . htmlspecialchars($admin_password) . "</p>";
        echo "<hr>";
        echo "<p style='font-weight: bold; color: red;'>SECURITY WARNING: Please delete this file (setup_admin.php) from your server immediately!</p>";
    } else {
        echo "<p style='color: red;'>Error: Could not execute the query. Something went wrong.</p>";
    }

    // Close statement
    unset($stmt);
} else {
    echo "<p style='color: red;'>Error: Could not prepare the query.</p>";
}

// Close connection
unset($pdo);
?>
