<?php
require 'db.php';

// GET STUDENT FOR EDITING
if(isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
    $stmt->execute([$_GET['id']]);
    $student = $stmt->fetch();
}

// UPDATE STUDENT
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['course'], $_POST['id']]);
    echo "<p>Student updated!</p>";
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h2>Edit Student</h2>
    <a href="index.php">← Back to list</a>
    
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
        
        Name: <br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required><br><br>
        
        Email: <br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required><br><br>
        
        Course: <br>
        <input type="text" name="course" value="<?php echo htmlspecialchars($student['course']); ?>" required><br><br>
        
        <button type="submit">Update Student</button>
    </form>
</body>
</html>