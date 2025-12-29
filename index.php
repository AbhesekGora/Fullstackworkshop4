<?php
require 'db.php';

// DELETE STUDENT
if(isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    echo "<p>Student deleted!</p>";
}

// GET STUDENTS
$stmt = $conn->query("SELECT * FROM students ORDER BY id DESC");
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students List</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f2f2f2; }
        .btn { padding: 5px 10px; text-decoration: none; }
        .edit { background: blue; color: white; }
        .delete { background: red; color: white; }
    </style>
</head>
<body>
    <h2>Students List</h2>
    <a href="create.php">Add New Student</a>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Action</th>
        </tr>
        
        <?php foreach($students as $student): ?>
        <tr>
            <td><?php echo $student['id']; ?></td>
            <td><?php echo htmlspecialchars($student['name']); ?></td>
            <td><?php echo htmlspecialchars($student['email']); ?></td>
            <td><?php echo htmlspecialchars($student['course']); ?></td>
            <td>
                <a href="edit.php?id=<?php echo $student['id']; ?>" class="btn edit">Edit</a>
                <a href="?delete=<?php echo $student['id']; ?>" class="btn delete" 
                   onclick="return confirm('Delete this student?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>