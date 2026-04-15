<?php
include "koneksi.php";
session_start();

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $stmt = $koneksi->prepare("SELECT id, role FROM users WHERE username = ? AND password = ?");
        
        if (!$stmt) {
            $message = "Error prepare: " . $koneksi->error;
        } else {
            $stmt->bind_param("ss", $username, $password);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $_SESSION['id'] = $row['id'];
                $_SESSION['role'] = $row['role'];

                if ($row['role'] == 'admin') {
                    header("Location: admin.php", true, 302);
                } else {
                    header("Location: petugas.php", true, 302);
                }
                exit();
            } else {
                $message = "Login gagal! Username atau password salah. (User: " . htmlspecialchars($username) . ")";
            }
            $stmt->close();
        }
    } else {
        $message = "Username dan password harus diisi!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Kasir</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
    <div class="login-container">
       
        <div class="form-section">
            <h2>Login Kasir</h2>
            <p class="subtitle">Masukkan kredensial Anda</p>
            
            <?php if ($message): ?>
                <div class="message error">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username" required autofocus>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit">Login </button>
                <button type="button" onclick="window.location.href='register.php'">Register</button>
            </form>
            
            <div class="footer">
                <p>&copy; 2026 Sistem Kasir Toko</p>
            </div>
        </div>
    </div>
</body>
</html>
