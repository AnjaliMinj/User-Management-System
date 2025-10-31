 <?php
include('db.php');

if (!isset($_POST['id'])) {
    die("Error: ID not received.");
}

$id = intval($_POST['id']);
$sql = "DELETE FROM users WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>
