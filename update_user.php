<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? '');
    $email    = trim($_POST["email"] ?? '');
    $password = trim($_POST["password"] ?? '');

    // Check for empty fields
    if (empty($username) || empty($email)) {
        $_SESSION["update_error"] = "Username and email are required.";
        header("Location: profile.php");
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION["update_error"] = "Invalid email format.";
        header("Location: profile.php");
        exit();
    }

    // Check password length if provided
    if (!empty($password) && strlen($password) < 6) {
        $_SESSION["update_error"] = "Password must be at least 6 characters long.";
        header("Location: profile.php");
        exit();
    }

    $user_id = $_SESSION['user']['id'];

    // Check if email already exists for another user
    $check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $check->bind_param("si", $email, $user_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $_SESSION["update_error"] = "Email is already taken by another user.";
        $check->close();
        header("Location: profile.php");
        exit();
    }
    $check->close();

    // Update user information
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?');
        $stmt->bind_param('sssi', $username, $email, $hashed_password, $user_id);
    } else {
        $stmt = $conn->prepare('UPDATE users SET username = ?, email = ? WHERE id = ?');
        $stmt->bind_param('ssi', $username, $email, $user_id);
    }

    if ($stmt->execute()) {
        $_SESSION["update_success"] = "Your information has been updated successfully.";
        // Update session values
        $_SESSION['user']['username'] = $username;
        $_SESSION['user']['email'] = $email;
    } else {
        $_SESSION["update_error"] = "Failed to update your information. Please try again.";
    }

    $stmt->close();
    $conn->close();

    header("Location: profile.php");
    exit();
}
?>
