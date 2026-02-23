<?php
// Page to view all student records
// This file fetches and displays all students from database

// Include database connection
require_once 'db_connect.php';

// SQL query to fetch all students
$sql = "SELECT * FROM students ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View All Students</title>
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
            width: 900px;
            margin: 0 auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
        
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .delete-btn {
            padding: 5px 10px;
            border: 1px solid black;
            background-color: white;
            color: black;
            text-decoration: none;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            border: 2px solid black;
            text-decoration: none;
            color: black;
        }
        
        .no-records {
            text-align: center;
            padding: 20px;
            border: 1px solid black;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>All Student Records</h1>
        
        <?php
        // Check if there are any records
        if (mysqli_num_rows($result) > 0) {
        ?>
        
        <!-- Display students in table format -->
        <table>
            <thead>
                <tr>
                    <th>Roll No</th>
                    <th>Student Name</th>
                    <th>Class</th>
                    <th>Total Marks</th>
                    <th>Percentage</th>
                    <th>Grade</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Loop through each student record
                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?php echo $row['roll_no']; ?></td>
                    <td><?php echo $row['student_name']; ?></td>
                    <td><?php echo $row['class']; ?></td>
                    <td><?php echo $row['total_marks']; ?></td>
                    <td><?php echo $row['percentage']; ?>%</td>
                    <td><?php echo $row['grade']; ?></td>
                    <td>
                        <a href="delete_student.php?id=<?php echo $row['id']; ?>" class="delete-btn">Delete</a>
                    </td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
        
        <?php
        } else {
            // Display message if no records found
            echo '<div class="no-records">No student records found.</div>';
        }
        ?>
        
        <a href="index.php" class="back-link">Back to Home</a>
    </div>
</body>
</html>
