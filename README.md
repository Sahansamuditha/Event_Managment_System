# Student Event Management System

A lightweight web app to manage university events — built with PHP, MySQL, HTML, CSS, and JavaScript.

## Quick Links
- App entry: [index.php]
- Events list: [events.php]
- Event details & registration: [event_details.php]
- My registrations (student): [my_registrations.php]
- Admin dashboard: [admin_dashboard.php] 
- Add / Edit / Delete events (admin): [add_event.php], [edit_event.php], [delete_event.php] 
- View participants (admin): [view_participants.php]
- Auth: [login.php], [signup.php], [logout.php]  
- Config & helpers: [config.php] — helper functions: [`isLoggedIn()`] [`isAdmin()`], [`redirect()`], [`sanitize()`] 
- DB schema: [db_structure.sql]
- Frontend assets: [style.css], [script.js]

## Features
- User signup/login with password hashing
- Student role: browse events, register, view registrations
- Admin role: create, update, delete events; view participants; dashboard stats
- Client-side validation + server-side sanitization
- Prevents duplicate registrations; enforces participant limits
- Uses PDO with prepared statements

## Requirements
- PHP 7.4+ with PDO
- MySQL 5.7+ (or compatible)
- Apache/Nginx
- Composer not required

## Installation
1. Import database:
   - Run: `mysql -u root -p < db_structure.sql` or use phpMyAdmin and import [db_structure.sql].
2. Update DB credentials:
   - Edit [config.php]: set DB_HOST, DB_USER, DB_PASS, DB_NAME.
3. Place files in web root (e.g. `C:\xampp\htdocs\event_management\`) and start server.
4. Open browser: `http://localhost/event_management/` .

## Default Demo Accounts (from db_structure.sql)
- Admin: `admin@university.edu` / `admin123`  
- Student: `john.doe@student.edu` / `student123`

## Security Notes
- Passwords hashed via PHP `password_hash()`.
- All DB access uses PDO prepared statements.
- Input sanitized with [`sanitize()`] and output escaped with `htmlspecialchars()`.
- Sessions started in [config.php].

## Development & Testing
- Client validation functions: [script.js] — form validators and search/filter UI.
- Styling: [style.css] — responsive layout and component styles.
- Test cases: signup/login flows, registration limits, admin CRUD, search/filter.

## Common Tasks
- Create event (admin): go to [admin_dashboard.php] → Add New Event.
- Edit event: [edit_event.php?id=EVENT_ID]
- Delete event: [delete_event.php?id=EVENT_ID] — deletions cascade to registrations.
- View participants: [view_participants.php?id=EVENT_ID]

## Troubleshooting
- DB connection error — verify credentials in [config.php] and that MySQL is running.
- Sessions not persisting — ensure `session_start()` is allowed  and headers sent after includes.
- Missing tables — re-import [db_structure.sql]

## Suggestions & Next Steps
- Add email notifications for registrations.
- Export participant lists as CSV.
- Add user profiles and password reset flow.
- Add role management UI for admins.

---

Project maintained locally in this workspace. For code-level helpers review [config.php] and client logic in [script.js]