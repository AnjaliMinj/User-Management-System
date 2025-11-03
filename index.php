 <?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
    <h2>User Management System </h2>
    <a href="add.php" class="btn">+ Add Users</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM users");
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['course']; ?></td>
            <td>
                <!-- Edit using POST -->
                <form action="edit.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                    <button type="submit" class="btn-edit">Edit</button>
                </form>

                <!-- Delete using POST -->
                <form action="delete.php" method="POST" style="display:inline;" onsubmit="return confirmDelete();">
                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                    <button type="submit" class="btn-delete">Delete</button>
                </form>
            </td>
        </tr>
    <?php } ?>
    </table>
     <a href="logout.php" class="btn" >Logout</a>

    
</body>
</html>
