<?php
session_start();
require_once 'includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // In a real application, you should fetch the user from the database and verify the password.
    // For now, we are using a simple check without a database.
    if ($username === 'admin' && $password === 'password') {
        $_SESSION['admin_username'] = $username;
        header('Location: dashboard.php');
        exit;
    } else {
        // Redirect back to the login page with an error
        header('Location: index.php?error=1');
        exit;
    }
} else {
    // If the form was not submitted, redirect to the login page
    header('Location: index.php');
    exit;
}
?>
