<?php
require_once 'config.php';


if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
$success = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
               
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                
               
                if ($user['role'] === 'admin') {
                    redirect('admin_dashboard.php');
                } else {
                    redirect('events.php');
                }
            } else {
                $error = 'Invalid email or password';
            }
        } catch (PDOException $e) {
            $error = 'Login failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Event Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo" ><img src="itumlogo.png" width="210" height="70" ></a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="events.php">Events</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="signup.php">Sign Up</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="form-container">
            <h2 style="text-align: center; color: var(--primary-color); margin-bottom: 1.5rem;">Login to Your Account</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="login.php" onsubmit="return validateLoginForm()">
                <div class="form-group">
                    <label for="login_email">Email Address</label>
                    <input type="email" id="login_email" name="email" class="form-control" required>
                    <div class="error-message"></div>
                </div>
                
                <div class="form-group">
                    <label for="login_password">Password</label>
                    <input type="password" id="login_password" name="password" class="form-control" required>
                    <div class="error-message"></div>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
                </div>
            </form>
            
            <p style="text-align: center; margin-top: 1rem;">
                Don't have an account? <a href="signup.php" style="color: var(--secondary-color);">Sign Up</a>
            </p>
            
            <div style="margin-top: 2rem; padding: 1rem; background-color: var(--light-bg); border-radius: 5px;">
                <p style="font-size: 0.9rem; color: var(--text-light); margin-bottom: 0.5rem;"><strong>Demo Accounts:</strong></p>
                <p style="font-size: 0.85rem; margin: 0.25rem 0;">Admin: admin@university.edu / admin123</p>
                <p style="font-size: 0.85rem; margin: 0.25rem 0;">Student: john.doe@student.edu / student123</p>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Student Event Management System. All rights reserved.</p>
        <p>Designed for University Students</p>
        <p>Student ID : 23IT0528</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>