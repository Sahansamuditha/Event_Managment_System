<?php
require_once 'config.php';

// events
$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC");
$events = $stmt->fetchAll();
?>

<html>
<head>
    
    <title>All Events - Student Event Management</title>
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
        <h1 style="color: var(--primary-color); margin-bottom: 1rem;">All Events</h1>
        
        
        <div class="search-container">
            <div class="search-bar">
                <input type="text" id="searchInput" class="search-input" placeholder="Search events by title, description, or venue..." onkeyup="searchEvents()">
                <select class="form-control" onchange="filterByStatus(this.value)" style="max-width: 200px;">
                    <option value="all">All Status</option>
                    <option value="upcoming">Upcoming</option>
                    <option value="ongoing">Ongoing</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
        </div>

        
        <div class="card-grid">
            <?php if (count($events) > 0): ?>
                <?php foreach ($events as $event): ?>
                    <?php
                    
                    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM registrations WHERE event_id = ?");
                    $stmt->execute([$event['event_id']]);
                    $participant_count = $stmt->fetch()['count'];
                    ?>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                            <span class="badge badge-<?php echo $event['status']; ?>">
                                <?php echo ucfirst($event['status']); ?>
                            </span>
                        </div>
                        <div class="card-meta">
                            <span>Date:  <?php echo date('M d, Y', strtotime($event['event_date'])); ?></span>
                            <span>Time:  <?php echo date('g:i A', strtotime($event['event_time'])); ?></span>
                        </div>
                        <div class="card-meta">
                            <span>Location: <?php echo htmlspecialchars($event['venue']); ?></span>
                        </div>
                        <div class="card-body">
                            <p><?php echo htmlspecialchars(substr($event['description'], 0, 150)) . '...'; ?></p>
                        </div>
                        <div class="card-footer">
                            <div>
                                <p style="margin: 0; font-size: 0.9rem;"><strong>Organizer:</strong> <?php echo htmlspecialchars($event['organizer']); ?></p>
                                <p style="margin: 0; font-size: 0.9rem; color: var(--text-light);">
                                    <?php echo $participant_count; ?> / <?php echo $event['max_participants']; ?> registered
                                </p>
                            </div>
                            <a href="event_details.php?id=<?php echo $event['event_id']; ?>" class="btn btn-small btn-primary">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="card" style="grid-column: 1 / -1; text-align: center;">
                    <p>No events available at the moment.</p>
                </div>
            <?php endif; ?>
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