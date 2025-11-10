<?php
// login.php

// Simulate a successful login (no database used)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // (Optional) Add basic check just for fun
    if (!empty($username) && !empty($password)) {
        // Redirect to home page
        header("Location: home.php");
        exit();
    } else {
        echo "Please enter username and password.";
    }
}
?>
