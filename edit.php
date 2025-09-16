<?php
include 'db.php';

// Get student data
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM students WHERE id=$id");
    $student = $result->fetch_assoc();
}

// Update data
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $class = $_POST['class'];
    $department = $_POST['department'];

    $sql = "UPDATE students SET name='$name', age='$age', class='$class', department='$department' WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
      <link rel="stylesheet" href="edit.css">
</head>
<body>
    
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

        <label>Name:</label>
        <input type="text" name="name" value="<?php echo $student['name']; ?>" required><br><br>

        <label>Age:</label>
        <input type="number" name="age" value="<?php echo $student['age']; ?>" required><br><br>

        <label>Address:</label>
        <input type="text" name="class" value="<?php echo $student['class']; ?>" required><br><br>

        <label>Department:</label>
        <input type="text" name="department" value="<?php echo $student['department']; ?>" required><br><br>

        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>
