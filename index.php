<?php

require_once 'config.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    $role = getUserRole();
    if ($role == 'student') redirect('student/dashboard.php');
    if ($role == 'librarian') redirect('librarian/dashboard.php');
    if ($role == 'admin') redirect('admin/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'student') redirect('student/dashboard.php');
            if ($user['role'] == 'librarian') redirect('librarian/dashboard.php');
            if ($user['role'] == 'admin') redirect('admin/dashboard.php');
        } else {
            $error = 'Invalid password!';
        }
    } else {
        $error = 'User not found!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-logo">
                <div class="icon">
                    <svg viewBox="0 0 24 24"><path d="M12 11.55C9.64 9.35 6.48 8 3 8v11c3.48 0 6.64 1.35 9 3.55 2.36-2.19 5.52-3.55 9-3.55V8c-3.48 0-6.64 1.35-9 3.55zM12 8c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3z"/></svg>
                </div>
                <h1>Library Management</h1>
                <p>Book Issue & Return System</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M11 7L9.6 8.4l2.6 2.6H2v2h10.2l-2.6 2.6L11 17l5-5-5-5zm9 12h-8v2h8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-8v2h8v14z"/></svg>
                    Login
                </button>
            </form>

            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
                <p style="font-size: 12px; color: #718096; text-align: center; margin-bottom: 10px;">Demo Credentials:</p>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; font-size: 11px; color: #718096;">
                    <div style="text-align: center; padding: 8px; background: #f7fafc; border-radius: 8px;">
                        <strong style="color: #667eea;">Student</strong><br>
                        ayaan / password
                    </div>
                    <div style="text-align: center; padding: 8px; background: #f7fafc; border-radius: 8px;">
                        <strong style="color: #667eea;">Librarian</strong><br>
                        librarian / password
                    </div>
                    <div style="text-align: center; padding: 8px; background: #f7fafc; border-radius: 8px;">
                        <strong style="color: #667eea;">Admin</strong><br>
                        admin / password
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
