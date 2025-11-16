<?php
require_once 'config.php';
?>

<html>
<head>
    
    <title>Student Event Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar" >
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
        <section class="hero" >
                
            <h1>Welcome to Student Event Management</h1>
            <p>Discover, Register, and Participate in Amazing University Events</p>
            <a href="events.php" class="btn btn-primary">Browse Events</a>
            <?php if (!isLoggedIn()): ?>
                <a href="signup.php" class="btn btn-success">Get Started</a>
            <?php endif; ?>
        </section>

        <section>
            <h2 style="margin-bottom: 1rem; color: var(--primary-color);">Upcoming Events</h2>
            <div class="card-grid">
                <?php
                $stmt = $pdo->query("SELECT * FROM events WHERE status = 'upcoming' ORDER BY event_date ASC LIMIT 3");
                $events = $stmt->fetchAll();
                
                if (count($events) > 0):
                    foreach ($events as $event):
                ?>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                        <span class="badge badge-upcoming"><?php echo ucfirst($event['status']); ?></span>
                    </div>
                    <div class="card-meta">
                        <span><?php echo date('M d, Y', strtotime($event['event_date'])); ?></span>
                        <span> <?php echo date('g:i A', strtotime($event['event_time'])); ?></span>
                    </div>
                    <div class="card-meta">
                        <span><?php echo htmlspecialchars($event['venue']); ?></span>
                    </div>
                    <div class="card-body">
                        <p><?php echo htmlspecialchars(substr($event['description'], 0, 120)) . '...'; ?></p>
                    </div>
                    <div class="card-footer">
                        <span><strong>Organizer:</strong> <?php echo htmlspecialchars($event['organizer']); ?></span>
                        <a href="event_details.php?id=<?php echo $event['event_id']; ?>" class="btn btn-small">View Details</a>
                    </div>
                </div>
                <?php 
                    endforeach;
                else:
                ?>
                <p>No upcoming events at the moment.</p>
                <?php endif; ?>
            </div>
        </section>

        <section style="margin-top: 3rem;">
            <h2 style="margin-bottom: 1rem; color: var(--primary-color); text-align: center;">Why Choose This site?</h2>
            <div class="card-grid">
                <div class="card">
                    <h3 style="color: var(--secondary-color);"> Easy Registration</h3>
                    <p>Quick and hassle-free event registration process with instant confirmation.</p>
                </div>
                <div class="card">
                    <h3 style="color: var(--secondary-color);"> Real-time Updates</h3>
                    <p>Stay informed about event changes, new additions, and important announcements.</p>
                </div>
                <div class="card">
                    <h3 style="color: var(--secondary-color);"> Track Participation</h3>
                    <p>View your registration history and manage your event participations easily.</p>
                </div>
            </div>
        </section>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Student Event Management System. All rights reserved.</p>
        <p>Designed for University Students</p>
        <p>Student ID : 23IT0528</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>