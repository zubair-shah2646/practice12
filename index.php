<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>College Student Form</title>
    <link rel="stylesheet" type="text/css" href="style.css">

</head>
<body>
    <h2>College Student Registration</h2>
    <form method="POST" action="">
        <label>Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Age:</label>
        <input type="number" name="age" required><br><br>

        <label>Address:</label>
        <input type="text" name="class" required><br><br>

        <label>Department:</label>
        <input type="text" name="department" required><br><br>

        <button type="submit" name="submit">Save</button>
    </form>
    <hr>

    <!-- Search Bar -->
    <form method="GET" action="">
        <input type="text" name="search" placeholder="Search by name or department">
        <button type="submit">Search</button>
    </form>
    <br>

    <!-- Show Data in Table -->
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Address</th>
            <th>Department</th>
            <th>Actions</th>
        </tr>

        <?php
        // Save Data
        if (isset($_POST['submit'])) {
            $name = $_POST['name'];
            $age = $_POST['age'];
            $class = $_POST['class'];
            $department = $_POST['department'];

            $sql = "INSERT INTO students (name, age, class, department) VALUES ('$name','$age','$class','$department')";
            if ($conn->query($sql)) {
                echo "<p>✅ Student Added Successfully!</p>";
            } else {
                echo "❌ Error: " . $conn->error;
            }
        }

        // Search Data
        if (isset($_GET['search']) && $_GET['search'] != "") {
            $search = $_GET['search'];
            $result = $conn->query("SELECT * FROM students WHERE name LIKE '%$search%' OR department LIKE '%$search%'");
        } else {
            $result = $conn->query("SELECT * FROM students");
        }

        // Display Data
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['name']."</td>
                    <td>".$row['age']."</td>
                    <td>".$row['class']."</td>
                    <td>".$row['department']."</td>
                    <td>
                        <a href='edit.php?id=".$row['id']."'>Edit</a> | 
                        <a href='delete.php?id=".$row['id']."' onclick=\"return confirm('Are you sure?');\">Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>
