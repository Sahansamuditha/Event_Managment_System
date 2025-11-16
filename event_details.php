<?php
require_once 'config.php';


if (!isset($_GET['id'])) {
    redirect('events.php');
}

$event_id = (int)$_GET['id'];


$stmt = $pdo->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->execute([$event_id]);
$event = $stmt->fetch();

if (!$event) {
    redirect('events.php');
}


$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM registrations WHERE event_id = ?");
$stmt->execute([$event_id]);
$participant_count = $stmt->fetch()['count'];


$already_registered = false;
if (isLoggedIn()) {
    $stmt = $pdo->prepare("SELECT * FROM registrations WHERE event_id = ? AND user_id = ?");
    $stmt->execute([$event_id, $_SESSION['user_id']]);
    $already_registered = $stmt->fetch() !== false;
}

$error = '';
$success = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    $student_id = sanitize($_POST['student_id']);
    $contact_number = sanitize($_POST['contact_number']);
    
    if (empty($student_id) || empty($contact_number)) {
        $error = 'Please fill in all fields';
    } elseif ($already_registered) {
        $error = 'You are already registered for this event';
    } elseif ($participant_count >= $event['max_participants']) {
        $error = 'This event is already full';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO registrations (user_id, event_id, student_id, contact_number) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $event_id, $student_id, $contact_number]);
            
            $success = 'Registration successful! You have been registered for this event.';
            $already_registered = true;
            $participant_count++;
        } catch (PDOException $e) {
            $error = 'Registration failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['title']); ?> - Event Details</title>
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
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li><a href="admin_dashboard.php">Admin Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="my_registrations.php">My Registrations</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div style="background: var(--white); padding: 2rem; border-radius: 10px; box-shadow: var(--shadow);">
        
            <div style="margin-bottom: 2rem;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                    <h1 style="color: var(--primary-color); margin: 0;"><?php echo htmlspecialchars($event['title']); ?></h1>
                    <span class="badge badge-<?php echo $event['status']; ?>" style="font-size: 1rem;">
                        <?php echo ucfirst($event['status']); ?>
                    </span>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin: 1.5rem 0;">
                    <div style="padding: 1rem; background: var(--light-bg); border-radius: 5px;">
                        <strong>📅 Date:</strong><br>
                        <?php echo date('l, F d, Y', strtotime($event['event_date'])); ?>
                    </div>
                    <div style="padding: 1rem; background: var(--light-bg); border-radius: 5px;">
                        <strong>🕐 Time:</strong><br>
                        <?php echo date('g:i A', strtotime($event['event_time'])); ?>
                    </div>
                    <div style="padding: 1rem; background: var(--light-bg); border-radius: 5px;">
                        <strong>📍 Venue:</strong><br>
                        <?php echo htmlspecialchars($event['venue']); ?>
                    </div>
                    <div style="padding: 1rem; background: var(--light-bg); border-radius: 5px;">
                        <strong>👤 Organizer:</strong><br>
                        <?php echo htmlspecialchars($event['organizer']); ?>
                    </div>
                </div>
                
                <div style="padding: 1rem; background: var(--light-bg); border-radius: 5px; margin-bottom: 1.5rem;">
                    <strong>👥 Participants:</strong> 
                    <?php echo $participant_count; ?> / <?php echo $event['max_participants']; ?> registered
                    <?php if ($participant_count >= $event['max_participants']): ?>
                        <span style="color: var(--accent-color); font-weight: bold;"> - FULL</span>
                    <?php endif; ?>
                </div>
                
                <h3 style="color: var(--primary-color); margin-bottom: 0.5rem;">Description</h3>
                <p style="line-height: 1.8;"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
            </div>

            <!-- Registration Form -->
            <?php if (isLoggedIn() && $_SESSION['role'] === 'student'): ?>
                <div style="border-top: 2px solid var(--light-bg); padding-top: 2rem;">
                    <h3 style="color: var(--primary-color); margin-bottom: 1rem;">Register for this Event</h3>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($already_registered): ?>
                        <div class="alert alert-info">You are already registered for this event.</div>
                    <?php elseif ($participant_count >= $event['max_participants']): ?>
                        <div class="alert alert-error">Sorry, this event is already full.</div>
                    <?php else: ?>
                        <form method="POST" onsubmit="return validateRegistrationForm()">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <div class="form-group">
                                    <label for="name">Full Name</label>
                                    <input type="text" id="name" name="name" class="form-control" 
                                           value="<?php echo htmlspecialchars($_SESSION['name']); ?>" readonly>
                                </div>
                                
                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" id="email" name="email" class="form-control" 
                                           value="<?php echo htmlspecialchars($_SESSION['email']); ?>" readonly>
                                </div>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <div class="form-group">
                                    <label for="student_id">Student ID</label>
                                    <input type="text" id="student_id" name="student_id" class="form-control" required>
                                    <div class="error-message"></div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="contact_number">Contact Number</label>
                                    <input type="tel" id="contact_number" name="contact_number" class="form-control" required>
                                    <div class="error-message"></div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success">Register Now</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php elseif (!isLoggedIn()): ?>
                <div style="border-top: 2px solid var(--light-bg); padding-top: 2rem;">
                    <div class="alert alert-info">
                        Please <a href="login.php" style="color: var(--secondary-color); font-weight: bold;">login</a> 
                        to register for this event.
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div style="margin-top: 1rem;">
            <a href="events.php" class="btn btn-primary">← Back to Events</a>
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