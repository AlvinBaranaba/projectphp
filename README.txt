Automotive Placement Management System

Setup Instructions:

1. Database Setup:
   - Open XAMPP Control Panel and start Apache and MySQL.
   - Open your browser and go to http://localhost/phpmyadmin
   - Create a new database named 'automotive_placement'.
   - Import the 'sql/database.sql' file located in this project folder into the database.

2. Configuration:
   - The database connection settings are in 'db_connect.php'.
   - Default settings:
     - Host: localhost
     - User: root
     - Password: (empty)
     - Database: automotive_placement

3. Running the Application:
   - Move this project folder to your XAMPP 'htdocs' directory (e.g., C:\xampp\htdocs\HTMLPROJECT2).
   - Open your browser and visit http://localhost/HTMLPROJECT2/index.php

Features:
- User Registration and Login (Students)
- Student Dashboard: Apply for placements, View application status.
- Admin Dashboard: Manage organizations (Add/View).
- Role-based access control.

Note: To create an admin user, you can manually insert a record into the 'users' table with role='admin' using phpMyAdmin, or modify the registration code temporarily.
