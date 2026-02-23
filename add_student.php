<?php
// Page to add student marks
// This file handles form display and data insertion

// Include database connection
require_once 'db_connect.php';

// Initialize message variable
$message = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get form data and store in variables
    $roll_no = $_POST['roll_no'];
    $student_name = $_POST['student_name'];
    $class = $_POST['class'];
    $subject1 = (int)$_POST['subject1'];
    $subject2 = (int)$_POST['subject2'];
    $subject3 = (int)$_POST['subject3'];
    $subject4 = (int)$_POST['subject4'];
    $subject5 = (int)$_POST['subject5'];
    
    // Calculate total marks
    $total_marks = $subject1 + $subject2 + $subject3 + $subject4 + $subject5;
    
    // Calculate percentage
    $percentage = $total_marks / 5;
    
    // Determine grade based on percentage
    if ($percentage >= 75) {
        $grade = 'A';
    } elseif ($percentage >= 60) {
        $grade = 'B';
    } elseif ($percentage >= 50) {
        $grade = 'C';
    } else {
        $grade = 'Fail';
    }
    
    // SQL query to insert data into students table
    $sql = "INSERT INTO students (roll_no, student_name, class, subject1, subject2, subject3, subject4, subject5, total_marks, percentage, grade) 
            VALUES ('$roll_no', '$student_name', '$class', $subject1, $subject2, $subject3, $subject4, $subject5, $total_marks, $percentage, '$grade')";
    
    // Execute query and check result
    if (mysqli_query($conn, $sql)) {
        $message = "Student record added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student Marks</title>
    <style>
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
            width: 500px;
            margin: 0 auto;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
            border: 1px solid black;
            box-sizing: border-box;
        }
        
        input[type="submit"] {
            padding: 10px 20px;
            border: 2px solid black;
            background-color: white;
            color: black;
            cursor: pointer;
            font-size: 14px;
        }
        
        input[type="submit"]:hover {
            background-color: black;
            color: white;
        }
        
        .message {
            text-align: center;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid black;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            border: 2px solid black;
            text-decoration: none;
            color: black;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add Student Marks</h1>
        
        <!-- Display success or error message -->
        <?php if ($message != '') { ?>
            <div class="message"><?php echo $message; ?></div>
        <?php } ?>
        
        <!-- Student marks entry form -->
        <form method="POST" action="">
            <div class="form-group">
                <label>Roll Number:</label>
                <input type="text" name="roll_no" required>
            </div>
            
            <div class="form-group">
                <label>Student Name:</label>
                <input type="text" name="student_name" required>
            </div>
            
            <div class="form-group">
                <label>Class:</label>
                <input type="text" name="class" required>
            </div>
            
            <div class="form-group">
                <label>Subject 1 Marks:</label>
                <input type="number" name="subject1" min="0" max="100" required>
            </div>
            
            <div class="form-group">
                <label>Subject 2 Marks:</label>
                <input type="number" name="subject2" min="0" max="100" required>
            </div>
            
            <div class="form-group">
                <label>Subject 3 Marks:</label>
                <input type="number" name="subject3" min="0" max="100" required>
            </div>
            
            <div class="form-group">
                <label>Subject 4 Marks:</label>
                <input type="number" name="subject4" min="0" max="100" required>
            </div>
            
            <div class="form-group">
                <label>Subject 5 Marks:</label>
                <input type="number" name="subject5" min="0" max="100" required>
            </div>
            
            <div class="form-group">
                <input type="submit" value="Add Student">
            </div>
        </form>
        
        <a href="index.php" class="back-link">Back to Home</a>
    </div>
</body>
</html>
