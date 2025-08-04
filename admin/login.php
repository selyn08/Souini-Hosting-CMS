<?php
session_start();
require_once '../includes/db.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if username and password are set and not empty
    if (empty(trim($_POST["username"])) || empty(trim($_POST["password"]))) {
        header("location: index.php?error=2"); // Error 2: fields empty
        exit();
    }

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Prepare a select statement
    $sql = "SELECT id, username, password FROM admins WHERE username = :username";

    if ($stmt = $pdo->prepare($sql)) {
        // Bind variables to the prepared statement as parameters
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);

        // Attempt to execute the prepared statement
        if ($stmt->execute()) {
            // Check if username exists, if yes then verify password
            if ($stmt->rowCount() == 1) {
                if ($row = $stmt->fetch()) {
                    $id = $row["id"];
                    $hashed_password = $row["password"];
                    if (password_verify($password, $hashed_password)) {
                        // Password is correct, so start a new session
                        session_regenerate_id(true); // Prevent session fixation

                        // Store data in session variables
                        $_SESSION["admin_loggedin"] = true;
                        $_SESSION["admin_id"] = $id;
                        $_SESSION["admin_username"] = $username;

                        // Redirect user to dashboard page
                        header("location: dashboard.php");
                        exit();
                    } else {
                        // Password is not valid
                        header("location: index.php?error=1"); // Error 1: invalid credentials
                        exit();
                    }
                }
            } else {
                // Username doesn't exist
                header("location: index.php?error=1"); // Error 1: invalid credentials
                exit();
            }
        } else {
            // This should be logged, not shown to user
            die("Oops! Something went wrong. Please try again later.");
        }

        // Close statement
        unset($stmt);
    }
    // Close connection
    unset($pdo);
} else {
    // If not a POST request, redirect to login page
    header("location: index.php");
    exit();
}
?>
