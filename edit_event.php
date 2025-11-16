<?php
require_once 'config.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

// Check if event ID is provided
if (!isset($_GET['id'])) {
    redirect('admin_dashboard.php');
}

$event_id = (int)$_GET['id'];

// Fetch event details
$stmt = $pdo->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->execute([$event_id]);
$event = $stmt->fetch();

if (!$event) {
    redirect('admin_dashboard.php');
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $venue = sanitize($_POST['venue']);
    $organizer = sanitize($_POST['organizer']);
    $max_participants = (int)$_POST['max_participants'];
    $status = $_POST['status'];
    
    // Validation
    if (empty($title) || empty($event_date) || empty($event_time) || empty($venue) || empty($organizer)) {
        $error = 'Please fill in all required fields';
    } elseif ($max_participants < 1) {
        $error = 'Maximum participants must be at least 1';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE events SET title = ?, description = ?, event_date = ?, event_time = ?, venue = ?, organizer = ?, max_participants = ?, status = ? WHERE event_id = ?");
            $stmt->execute([$title, $description, $event_date, $event_time, $venue, $organizer, $max_participants, $status, $event_id]);
            
            $success = 'Event updated successfully!';
            
            // Refresh event data
            $stmt = $pdo->prepare("SELECT * FROM events WHERE event_id = ?");
            $stmt->execute([$event_id]);
            $event = $stmt->fetch();
        } catch (PDOException $e) {
            $error = 'Failed to update event. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - Admin Dashboard</title>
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
                <li><a href="admin_dashboard.php">Admin Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="form-container" style="max-width: 800px;">
            <h2 style="text-align: center; color: var(--primary-color); margin-bottom: 1.5rem;">Edit Event</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" onsubmit="return validateEventForm()">
                <div class="form-group">
                    <label for="event_title">Event Title *</label>
                    <input type="text" id="event_title" name="title" class="form-control" required 
                           value="<?php echo htmlspecialchars($event['title']); ?>">
                    <div class="error-message"></div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="4"><?php echo htmlspecialchars($event['description']); ?></textarea>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="event_date">Event Date *</label>
                        <input type="date" id="event_date" name="event_date" class="form-control" required
                               value="<?php echo $event['event_date']; ?>">
                        <div class="error-message"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="event_time">Event Time *</label>
                        <input type="time" id="event_time" name="event_time" class="form-control" required
                               value="<?php echo $event['event_time']; ?>">
                        <div class="error-message"></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="venue">Venue *</label>
                    <input type="text" id="venue" name="venue" class="form-control" required
                           value="<?php echo htmlspecialchars($event['venue']); ?>">
                    <div class="error-message"></div>
                </div>
                
                <div class="form-group">
                    <label for="organizer">Organizer *</label>
                    <input type="text" id="organizer" name="organizer" class="form-control" required
                           value="<?php echo htmlspecialchars($event['organizer']); ?>">
                    <div class="error-message"></div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="max_participants">Max Participants *</label>
                        <input type="number" id="max_participants" name="max_participants" class="form-control" 
                               min="1" value="<?php echo $event['max_participants']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status *</label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="upcoming" <?php echo ($event['status'] === 'upcoming') ? 'selected' : ''; ?>>Upcoming</option>
                            <option value="ongoing" <?php echo ($event['status'] === 'ongoing') ? 'selected' : ''; ?>>Ongoing</option>
                            <option value="completed" <?php echo ($event['status'] === 'completed') ? 'selected' : ''; ?>>Completed</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-success" style="margin-right: 1rem;">Update Event</button>
                    <a href="admin_dashboard.php" class="btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Student Event Management System. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>