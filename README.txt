================================================================================
           STUDENT MARKSHEET / REPORT CARD MANAGEMENT SYSTEM
================================================================================

PROJECT OVERVIEW:
----------------
This is a simple Student Marksheet Management System built using:
- Frontend: HTML and CSS
- Backend: Core PHP (Procedural)
- Database: MySQL

FEATURES:
---------
1. Add Student Marks - Enter student details and marks for 5 subjects
2. Automatic Calculation - Total, Percentage, and Grade calculated automatically
3. View All Students - Display all student records in table format
4. Delete Student - Remove student records with confirmation

GRADE CALCULATION:
-----------------
- A Grade: Percentage >= 75%
- B Grade: Percentage >= 60%
- C Grade: Percentage >= 50%
- Fail: Percentage < 50%

================================================================================
                           SETUP INSTRUCTIONS
================================================================================

STEP 1: Install XAMPP
---------------------
1. Download XAMPP from: https://www.apachefriends.org/
2. Install XAMPP on your computer
3. Default installation path: C:\xampp (Windows)

STEP 2: Start XAMPP Services
----------------------------
1. Open XAMPP Control Panel
2. Start "Apache" service (for PHP)
3. Start "MySQL" service (for database)
4. Both services should show green color when running

STEP 3: Setup Project Files
---------------------------
1. Open file explorer and go to: C:\xampp\htdocs\
2. Create a new folder named: "marksheet_system"
3. Copy all project files to this folder:
   - db_connect.php
   - index.php
   - add_student.php
   - view_students.php
   - delete_student.php
   - database_setup.sql

STEP 4: Create Database
-----------------------
Method 1 - Using phpMyAdmin:
1. Open browser and go to: http://localhost/phpmyadmin
2. Click on "SQL" tab
3. Copy and paste all content from "database_setup.sql" file
4. Click "Go" button to execute

Method 2 - Using MySQL Command Line:
1. Open XAMPP Control Panel
2. Click "Shell" button
3. Type: mysql -u root -p
4. Press Enter (no password needed for default XAMPP)
5. Type: source C:/xampp/htdocs/marksheet_system/database_setup.sql
6. Press Enter

STEP 5: Run the Project
-----------------------
1. Open web browser (Chrome, Firefox, etc.)
2. Type in address bar: http://localhost/marksheet_system/
3. Press Enter
4. The home page should load with two buttons

================================================================================
                         FILE STRUCTURE EXPLANATION
================================================================================

db_connect.php:
- Establishes connection with MySQL database
- Contains database configuration (host, username, password, database name)
- Uses procedural mysqli functions

index.php:
- Home page of the application
- Contains navigation buttons to Add Student and View Students pages
- Simple black and white design

add_student.php:
- Form to enter student details and marks
- PHP logic to calculate total, percentage, and grade
- Inserts data into database
- Shows success/error messages

view_students.php:
- Displays all student records in HTML table
- Fetches data from database using SELECT query
- Shows delete button for each record

delete_student.php:
- Handles student record deletion
- Shows confirmation page before deletion
- Uses GET method to receive student ID
- Redirects back to view page after deletion

database_setup.sql:
- Contains SQL queries to create database and table
- Can be run in phpMyAdmin or MySQL command line

================================================================================
                              TROUBLESHOOTING
================================================================================

Problem: "Connection failed" error
Solution: 
- Check if MySQL service is running in XAMPP
- Verify database name in db_connect.php matches created database

Problem: "Table doesn't exist" error
Solution:
- Run database_setup.sql file to create table
- Check if correct database is selected

Problem: Page not found (404 error)
Solution:
- Verify files are in C:\xampp\htdocs\marksheet_system\
- Check Apache service is running
- Try URL: http://localhost/marksheet_system/index.php

Problem: Cannot add student (no error shown)
Solution:
- Check if all form fields are filled
- Verify marks are between 0-100
- Check database connection

================================================================================
                              VIVA QUESTIONS
================================================================================

Q: What is the purpose of this project?
A: To manage student marksheets digitally, allowing addition, viewing, and deletion of student records with automatic calculation of totals, percentages, and grades.

Q: Which PHP functions are used for database connection?
A: mysqli_connect() to establish connection, mysqli_query() to execute queries, mysqli_fetch_assoc() to fetch data.

Q: How is grade calculated?
A: Based on percentage: A (>=75%), B (>=60%), C (>=50%), Fail (<50%)

Q: Why procedural PHP instead of OOP?
A: Procedural PHP is simpler and easier to understand for beginners. It uses functions rather than classes and objects.

Q: What is the difference between GET and POST methods?
A: GET sends data through URL (visible), used here for delete operation. POST sends data in request body (hidden), used for form submission.

Q: How does the delete confirmation work?
A: First click sends ID to delete_student.php showing confirmation. Second click with confirm=yes parameter executes deletion.

================================================================================
