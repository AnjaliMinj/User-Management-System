 <?php include('db.php'); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Edit User</h2>

    <?php
    if (!isset($_POST['id'])) {
        die("Error: ID not received.");
    }

    $id = intval($_POST['id']);
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
    ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $row['id']; ?>">
        <input type="text" name="name" value="<?= $row['name']; ?>" required><br>
        <input type="email" name="email" value="<?= $row['email']; ?>" required><br>
        <input type="text" name="course" value="<?= $row['course']; ?>" required><br>
        <button type="submit" name="update">Update</button>
    </form>
    <a href="index.php" class="btn-back">← Back</a>

    <?php
    if (isset($_POST['update'])) {
        $id = intval($_POST['id']);
        $name = $_POST['name'];
        $email = $_POST['email'];
        $course = $_POST['course'];

        $sql = "UPDATE users SET name='$name', email='$email', course='$course' WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('User updated successfully!'); window.location='index.php';</script>";
        } else {
            echo "<p>Error: " . mysqli_error($conn) . "</p>";
        }
    }
    ?>
</body>
</html>
