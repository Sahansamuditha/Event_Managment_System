<?php
require_once 'config.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

// Fetch statistics
$total_events = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$total_registrations = $pdo->query("SELECT COUNT(*) FROM registrations")->fetchColumn();
$upcoming_events = $pdo->query("SELECT COUNT(*) FROM events WHERE status = 'upcoming'")->fetchColumn();

// Fetch all events
$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC");
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Student Event Management</title>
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
        <h1 style="color: var(--primary-color); margin-bottom: 0.5rem;">Admin Dashboard</h1>
        <p style="color: var(--text-light); margin-bottom: 2rem;">
            Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>! Manage events and view statistics.
        </p>

        <!-- Statistics Cards -->
        <div class="card-grid" style="margin-bottom: 2rem;">
            <div class="card" style="text-align: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h2 style="font-size: 2.5rem; margin: 0; color: white;"><?php echo $total_events; ?></h2>
                <p style="margin: 0; font-size: 1.2rem;">Total Events</p>
            </div>
            <div class="card" style="text-align: center; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                <h2 style="font-size: 2.5rem; margin: 0; color: white;"><?php echo $total_users; ?></h2>
                <p style="margin: 0; font-size: 1.2rem;">Total Students</p>
            </div>
            <div class="card" style="text-align: center; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                <h2 style="font-size: 2.5rem; margin: 0; color: white;"><?php echo $total_registrations; ?></h2>
                <p style="margin: 0; font-size: 1.2rem;">Total Registrations</p>
            </div>
            <div class="card" style="text-align: center; background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                <h2 style="font-size: 2.5rem; margin: 0; color: white;"><?php echo $upcoming_events; ?></h2>
                <p style="margin: 0; font-size: 1.2rem;">Upcoming Events</p>
            </div>
        </div>

        <!-- Add Event Button -->
        <div style="margin-bottom: 2rem;">
            <a href="add_event.php" class="btn btn-success">+ Add New Event</a>
        </div>

        <!-- Events Table -->
        <div class="table-container">
            <h2 style="color: var(--primary-color); margin-bottom: 1rem;">Manage Events</h2>
            <?php if (count($events) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Venue</th>
                            <th>Status</th>
                            <th>Participants</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $event): ?>
                            <?php
                            $stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id = ?");
                            $stmt->execute([$event['event_id']]);
                            $participant_count = $stmt->fetchColumn();
                            ?>
                            <tr>
                                <td><?php echo $event['event_id']; ?></td>
                                <td><?php echo htmlspecialchars($event['title']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($event['event_date'])); ?></td>
                                <td><?php echo date('g:i A', strtotime($event['event_time'])); ?></td>
                                <td><?php echo htmlspecialchars($event['venue']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $event['status']; ?>">
                                        <?php echo ucfirst($event['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo $participant_count; ?> / <?php echo $event['max_participants']; ?></td>
                                <td>
                                    <a href="view_participants.php?id=<?php echo $event['event_id']; ?>" class="btn btn-small" style="margin-right: 0.5rem;">View</a>
                                    <a href="edit_event.php?id=<?php echo $event['event_id']; ?>" class="btn btn-small btn-warning" style="margin-right: 0.5rem;">Edit</a>
                                    <button onclick="confirmDelete(<?php echo $event['event_id']; ?>)" class="btn btn-small btn-danger">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; padding: 2rem;">No events available.</p>
            <?php endif; ?>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Student Event Management System. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>