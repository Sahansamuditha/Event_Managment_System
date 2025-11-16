<?php
require_once 'config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

if (!isset($_GET['id'])) {
    redirect('admin_dashboard.php');
}

$event_id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->execute([$event_id]);
$event = $stmt->fetch();

if (!$event) {
    redirect('admin_dashboard.php');
}

$stmt = $pdo->prepare("
    SELECT r.*, u.name, u.email
    FROM registrations r
    JOIN users u ON r.user_id = u.user_id
    WHERE r.event_id = ?
    ORDER BY r.registration_date DESC
");
$stmt->execute([$event_id]);
$participants = $stmt->fetchAll();

include 'view_participants.html';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Participants - Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">EventHub</a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="events.php">Events</a></li>
                <li><a href="admin_dashboard.php">Admin Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
</div>

    <div class="container">
        <h1 style="color: var(--primary-color); margin-bottom: 0.5rem;">Event Participants</h1>
        <h2 style="color: var(--text-light); margin-bottom: 2rem;">
            <?= htmlspecialchars($event['title']); ?>
        </h2>
        
        <div style="margin-bottom: 2rem; padding: 1rem; background: var(--light-bg); border-radius: 5px;">
            <strong>Event Date:</strong> <?= date('F d, Y', strtotime($event['event_date'])); ?> 
            at <?= date('g:i A', strtotime($event['event_time'])); ?><br>
            <strong>Venue:</strong> <?= htmlspecialchars($event['venue']); ?><br>
            <strong>Total Participants:</strong> <?= count($participants); ?> / <?= $event['max_participants']; ?>
        </div>

        <?php if (count($participants) > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Reg ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Student ID</th>
                            <th>Contact Number</th>
                            <th>Registration Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($participants as $participant): ?>
                            <tr>
                                <td><?= $participant['reg_id']; ?></td>
                                <td><?= htmlspecialchars($participant['name']); ?></td>
                                <td><?= htmlspecialchars($participant['email']); ?></td>
                                <td><?= htmlspecialchars($participant['student_id']); ?></td>
                                <td><?= htmlspecialchars($participant['contact_number']); ?></td>
                                <td><?= date('M d, Y g:i A', strtotime($participant['registration_date'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="card" style="text-align: center; padding: 3rem;">
                <p>No participants have registered for this event yet.</p>
            </div>
        <?php endif; ?>
        
        <div style="margin-top: 2rem;">
            <a href="admin_dashboard.php" class="btn btn-primary">← Back to Dashboard</a>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Student Event Management System. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
