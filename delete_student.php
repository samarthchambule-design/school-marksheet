<?php
// Page to delete student record
// This file handles deletion with simple confirmation

// Include database connection
require_once 'db_connect.php';

// Initialize message variable
$message = '';

// Check if ID is provided in URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Check if confirmation is received
    if (isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
        // SQL query to delete student record
        $sql = "DELETE FROM students WHERE id = $id";
        
        // Execute query and check result
        if (mysqli_query($conn, $sql)) {
            // Redirect to view page after successful deletion
            header("Location: view_students.php");
            exit();
        } else {
            $message = "Error deleting record: " . mysqli_error($conn);
        }
    }
    
    // Fetch student details for confirmation
    $sql = "SELECT * FROM students WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $student = mysqli_fetch_assoc($result);
    
    // Check if student exists
    if (!$student) {
        $message = "Student not found.";
    }
} else {
    $message = "No student ID provided.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Student</title>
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
            margin: 50px auto;
            text-align: center;
        }
        
        .confirm-box {
            border: 2px solid black;
            padding: 30px;
            margin: 20px 0;
        }
        
        .student-info {
            margin: 20px 0;
            padding: 15px;
            border: 1px solid black;
            text-align: left;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px;
            border: 2px solid black;
            text-decoration: none;
            color: black;
            background-color: white;
        }
        
        .message {
            text-align: center;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid black;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Delete Student Record</h1>
        
        <!-- Display error message if any -->
        <?php if ($message != '') { ?>
            <div class="message"><?php echo $message; ?></div>
            <a href="view_students.php" class="btn">Back to View Students</a>
        <?php } elseif (isset($student)) { ?>
        
        <!-- Confirmation box -->
        <div class="confirm-box">
            <h3>Are you sure you want to delete this record?</h3>
            
            <!-- Display student information -->
            <div class="student-info">
                <p><strong>Roll No:</strong> <?php echo $student['roll_no']; ?></p>
                <p><strong>Name:</strong> <?php echo $student['student_name']; ?></p>
                <p><strong>Class:</strong> <?php echo $student['class']; ?></p>
                <p><strong>Total Marks:</strong> <?php echo $student['total_marks']; ?></p>
                <p><strong>Percentage:</strong> <?php echo $student['percentage']; ?>%</p>
                <p><strong>Grade:</strong> <?php echo $student['grade']; ?></p>
            </div>
            
            <!-- Confirmation buttons -->
            <a href="delete_student.php?id=<?php echo $id; ?>&confirm=yes" class="btn">Yes, Delete</a>
            <a href="view_students.php" class="btn">No, Cancel</a>
        </div>
        
        <?php } ?>
    </div>
</body>
</html>
