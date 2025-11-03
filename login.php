<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simple static check (for demo)
    if ($username == "admin" && $password == "12345") {
        $_SESSION['loggedin'] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid login credentials!";
    }
}
?>
  <link rel="stylesheet" href="style.css">
 <div class="login-box">
  <h2>Login</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Enter username" required><br>
    <input type="password" name="password" placeholder="Enter password" required><br>
    <button type="submit">Login</button>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
  </form>
</div>
