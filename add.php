<?php
include 'db.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $course = $_POST['course'];

    $stmt = $conn->prepare("INSERT INTO students (name, age, course) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $name, $age, $course);

    if($stmt->execute()){
        echo "New student added successfully. <a href='index.php'>Back to list</a>";
    } else {
        echo "Error: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h2>Add New Student</h2>
<form method="post" action="">
    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Age:</label><br>
    <input type="number" name="age" required><br><br>

    <label>Course:</label><br>
    <input type="text" name="course" required><br><br>

    <input type="submit" name="submit" value="Add Student" class="btn">
</form>
</body>
</html>
