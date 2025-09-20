<?php
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h2>Students List</h2>
<a href="add.php" class="btn">Add New Student</a>

<table border="1" class="student_table">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>
    <?php
    $sql = "SELECT * FROM students";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>". $row["id"] ."</td>";
            echo "<td>". $row["name"] ."</td>";
            echo "<td>". $row["age"] ."</td>";
            echo "<td>". $row["course"] ."</td>";
            echo "<td>
                    <a href='update.php?id=". $row["id"] ."'>Edit</a> | 
                    <a href='delete.php?id=". $row["id"] ."'>Delete</a>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No records found</td></tr>";
    }

    $conn->close();
    ?>
</table>
</body>
</html>
