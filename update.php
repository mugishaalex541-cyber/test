<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM students WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $course = $_POST['course'];

    $update_stmt = $conn->prepare("UPDATE students SET name=?, age=?, course=? WHERE id=?");
    $update_stmt->bind_param("sisi", $name, $age, $course, $id);

    if($update_stmt->execute()){
        echo "Student updated successfully. <a href='index.php'>Back to list</a>";
    } else {
        echo "Error: " . $conn->error;
    }
    $update_stmt->close();
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h2>Update Student</h2>
<form method="post" action="">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $student['name']; ?>" required><br><br>

    <label>Age:</label><br>
    <input type="number" name="age" value="<?php echo $student['age']; ?>" required><br><br>

    <label>Course:</label><br>
    <input type="text" name="course" value="<?php echo $student['course']; ?>" required><br><br>

    <input type="submit" name="update" value="Update Student" class="btn">
</form>
</body>
</html>
