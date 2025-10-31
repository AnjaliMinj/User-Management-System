 <?php include('db.php'); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Add New Users</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Enter Name" required><br>
        <input type="email" name="email" placeholder="Enter Email" required><br>
        <input type="text" name="course" placeholder="Enter Course" required><br>
        <button type="submit" name="submit">Save</button>
    </form>
    <a href="index.php" class="btn-back">← Back</a>

    <?php
    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $course = $_POST['course'];

        $sql = "INSERT INTO users (name, email, course) VALUES ('$name', '$email', '$course')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('User added successfully!'); window.location='index.php';</script>";
        } else {
            echo "<p>Error: " . mysqli_error($conn) . "</p>";
        }
    }
    ?>
</body>
</html>
