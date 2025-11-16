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

try {
    // Delete the event (registrations will be deleted automatically due to CASCADE)
    $stmt = $pdo->prepare("DELETE FROM events WHERE event_id = ?");
    $stmt->execute([$event_id]);
    
    $_SESSION['success_message'] = 'Event deleted successfully!';
} catch (PDOException $e) {
    $_SESSION['error_message'] = 'Failed to delete event. Please try again.';
}

redirect('admin_dashboard.php');
?>