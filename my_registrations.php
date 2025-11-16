<?php
require_once 'config.php';


if (!isLoggedIn() || $_SESSION['role'] !== 'student') {
    redirect('login.php');
}


$stmt = $pdo->prepare("
    SELECT r.*, e.title, e.description, e.event_date, e.event_time, e.venue, e.organizer, e.status
    FROM registrations r
    JOIN events e ON r.event_id = e.event_id
    WHERE r.user_id = ?
    ORDER BY e.event_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$registrations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Registrations - Student Event Management</title>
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
                <li><a href="my_registrations.php">My Registrations</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h1 style="color: var(--primary-color); margin-bottom: 0.5rem;">My Registrations</h1>
        <p style="color: var(--text-light); margin-bottom: 2rem;">
            Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>! Here are your registered events.
        </p>

        <?php if (count($registrations) > 0): ?>
            <div class="card-grid">
                <?php foreach ($registrations as $reg): ?>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><?php echo htmlspecialchars($reg['title']); ?></h3>
                            <span class="badge badge-<?php echo $reg['status']; ?>">
                                <?php echo ucfirst($reg['status']); ?>
                            </span>
                        </div>
                        <div class="card-meta">
                            <span>📅 <?php echo date('M d, Y', strtotime($reg['event_date'])); ?></span>
                            <span>🕐 <?php echo date('g:i A', strtotime($reg['event_time'])); ?></span>
                        </div>
                        <div class="card-meta">
                            <span>📍 <?php echo htmlspecialchars($reg['venue']); ?></span>
                        </div>
                        <div class="card-body">
                            <p><strong>Organizer:</strong> <?php echo htmlspecialchars($reg['organizer']); ?></p>
                            <p><strong>Student ID:</strong> <?php echo htmlspecialchars($reg['student_id']); ?></p>
                            <p><strong>Contact:</strong> <?php echo htmlspecialchars($reg['contact_number']); ?></p>
                            <p style="font-size: 0.85rem; color: var(--text-light);">
                                Registered on: <?php echo date('M d, Y g:i A', strtotime($reg['registration_date'])); ?>
                            </p>
                        </div>
                        <div class="card-footer">
                            <a href="event_details.php?id=<?php echo $reg['event_id']; ?>" class="btn btn-small btn-primary">View Event</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="card" style="text-align: center; padding: 3rem;">
                <h3 style="color: var(--text-light); margin-bottom: 1rem;">No Registrations Yet</h3>
                <p style="margin-bottom: 1.5rem;">You haven't registered for any events yet.</p>
                <a href="events.php" class="btn btn-primary">Browse Events</a>
            </div>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Student Event Management System. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>