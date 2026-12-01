CARPOOL FINDER - PHP & MYSQL MINI PROJECT
==========================================

REQUIREMENTS
- XAMPP (Apache + MySQL)
- PHP 8.0 or later
- A modern browser

INSTALLATION
1. Copy the Carpool_Finder folder into: C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Choose Import and select database.sql from this project folder.
   This creates the database named carpool_finder and its tables.
5. Check config/db.php. Default XAMPP settings are:
   host=localhost, database=carpool_finder, username=root, password blank.
6. Open http://localhost/Carpool_Finder/

FIRST USE
1. Register an account and choose Passenger or Driver.
2. Register a second account as Driver to test ride posting.
3. Log in as Driver, open Dashboard, then Post a ride.
4. Log out and log in as Passenger.
5. Find rides, book seats, and check My bookings.
6. Cancel a booking to see seats returned to availability.

OPTIONAL ADMIN ROLE
The starter release has no admin dashboard yet. To assign an account the admin role:
UPDATE users SET role='admin' WHERE email='your-email@example.com';
An admin management interface can be added as the next project milestone.

PROJECT NOTES
- This is a semester-project starter release, not a production ride marketplace.
- No online payment, identity verification, live maps, messaging, or email notifications.
- Use prepared PDO statements and password_hash/password_verify.
- For a public deployment, add CSRF protection, stricter validation, rate limiting,
  HTTPS, privacy controls, and a proper ride cancellation workflow.
