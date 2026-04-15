<?php
include "koneksi.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

  
    if (strtolower($username) === "admin") {
        echo "<div class='alert alert-error'>You cannot register as admin.</div>";
        exit;
    }

    
    $conn = new mysqli('localhost', 'root', '', 'toko');
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    
    $check_sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<div class='alert alert-error'>Username already taken.</div>";
    } else {
      
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $insert_sql = "INSERT INTO users (username, password, role) VALUES (?, ?, 'petugas')";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("ss", $username, $hashed);

        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>Registration successful. You can now login.</div>";
        } else {
            echo "<div class='alert alert-error'>Registration failed. Please try again.</div>";
        }
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <form class="auth-form" method="post">
            <h1>Register</h1>
            <label for="username">Choose Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Choose Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Register</button>
            <a href="login.php">Login</a>
        </form>
    </div>
</body>
</html>
