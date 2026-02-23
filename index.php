<?php
// Home page of Student Marksheet System
// This is the main entry point of the application
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Marksheet System</title>
    <style>
        /* Simple black and white styling */
        body {
            font-family: Arial, sans-serif;
            background-color: white;
            color: black;
            margin: 0;
            padding: 20px;
        }
        
        h1 {
            text-align: center;
            border-bottom: 2px solid black;
            padding-bottom: 10px;
        }
        
        .container {
            width: 600px;
            margin: 50px auto;
            text-align: center;
        }
        
        .button {
            display: inline-block;
            padding: 15px 30px;
            margin: 20px;
            border: 2px solid black;
            background-color: white;
            color: black;
            text-decoration: none;
            font-size: 16px;
        }
        
        .button:hover {
            background-color: black;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Student Marksheet Management System</h1>
        
        <!-- Navigation buttons -->
        <a href="add_student.php" class="button">Add Student Marks</a>
        <a href="view_students.php" class="button">View All Students</a>
    </div>
</body>
</html>
