<?php
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") 

    // Collect form data
    $fullname   = $_POST['fullname'];
    $mobile     = $_POST['mobile'];
    $email      = $_POST['email'];
    $address    = $_POST['address'];
    $username   = $_POST['username'];
    $password   = $_POST['password'];
    $confirm_pw = $_POST['confirm_password'];

    // Password check
    if ($password !== $confirm_pw) {
        echo "<h3>Passwords do not match!</h3>";
        exit();
    }

    // Password encryption (important)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Display data (for testing purpose)
    echo "<h2>Registration Successful</h2>";
    echo "<p><strong>Name:</strong> $fullname</p>";
    echo "<p><strong>Mobile:</strong> $mobile</p>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Address:</strong> $address</p>
