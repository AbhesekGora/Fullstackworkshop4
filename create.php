<?php
require 'db.php';

try{
    if($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['add_student'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $course=$_POST['course'];

        $sql="INSERT INTO students (name,email,course) VALUES(?,?,?)";
        $stmt=$conn->prepare($sql);
        $stmt->execute([$name,$email,$course]);
        echo "<p style='color:green;'>Student added successfully!</p>";
    }
} catch(PDOException $e){
    die("Failed to insert: ".$e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Student</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .container {
            max-width: 400px;
        }
        input {
            padding: 8px;
            margin: 5px 0 15px 0;
            width: 100%;
            box-sizing: border-box;
        }
        button {
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            margin-right: 10px;
        }
        .view-btn {
            background: #2196F3;
            padding: 10px 20px;
            color: white;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add New Student</h2>
        
        <!-- View Students Button -->
        <a href="index.php" class="view-btn">View Students</a>
        
        <br><br>
        
        <!-- Add Student Form -->
        <form method="POST">
            <label>Name:</label>
            <input type="text" name="name" required><br>
            
            <label>Email:</label>
            <input type="email" name="email" required><br>
            
            <label>Course:</label>
            <input type="text" name="course" required><br>
            
            <button type="submit" name="add_student">Add Student</button>
        </form>
    </div>
</body>
</html>