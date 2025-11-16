<?php
require_once 'config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
$success = '';

// Handle signup form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $error = 'Email already registered';
            } else {
                // Hash password and insert user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'student')");
                $stmt->execute([$name, $email, $hashed_password]);
                
                $success = 'Account created successfully! You can now login.';
            }
        } catch (PDOException $e) {
            $error = 'Registration failed. Please try again.';
        }
    }
}
?>

<html>
<head>

    <title>Sign Up - Student Event Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body >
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
                <h2 style="text-align: center; color: var(--primary-color); margin-bottom: 1.5rem;">Create Your Account</h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="signup.php" onsubmit="return validateSignupForm()">
                    <div class="form-group">
                        <label for="signup_name">Full Name</label>
                        <input type="text" id="signup_name" name="name" class="form-control" required>
                        <div class="error-message"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="signup_email">Email Address</label>
                        <input type="email" id="signup_email" name="email" class="form-control" required>
                        <div class="error-message"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="signup_password">Password</label>
                        <input type="password" id="signup_password" name="password" class="form-control" required>
                        <div class="error-message"></div>
                        <small style="color: var(--text-light);">Minimum 6 characters</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="signup_confirm_password">Confirm Password</label>
                        <input type="password" id="signup_confirm_password" name="confirm_password" class="form-control" required>
                        <div class="error-message"></div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-success" style="width: 100%;">Sign Up</button>
                    </div>
                </form>
                
                <p style="text-align: center; margin-top: 1rem;">
                    Already have an account? <a href="login.php" style="color: var(--secondary-color);">Login</a>
                </p>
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