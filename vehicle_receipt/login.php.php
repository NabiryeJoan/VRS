<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    // Get user by username
    $result = $conn->query("SELECT * FROM users WHERE username='$username' LIMIT 1");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify hashed password
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
            exit();
        } else {
            $error = "❌ Invalid login credentials!";
        }
    } else {
        $error = "❌ Invalid login credentials!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body { font-family: Arial; background: #f0f2f5; }
.container { max-width: 400px; margin: 100px auto; padding: 20px; background: white; border-radius: 8px; }
input { width: 100%; padding: 10px; margin: 8px 0; }
button { width: 100%; padding: 10px; background: #3498db; color: white; border: none; cursor: pointer; }
button:hover { background: #2980b9; }
.error { color: red; margin-bottom: 10px; }
</style>
</head>
<body>
<div class="container">
<h2>Login</h2>
<?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>
<form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form>
</div>
</body>
</html>
