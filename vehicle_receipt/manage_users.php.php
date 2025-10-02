<?php
session_start();
include 'db.php';

// Restrict to admins only
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

$message = "";

// ADD USER
if (isset($_POST['add_user'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $conn->real_escape_string($_POST['role']);

    $check = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($check->num_rows > 0) {
        $message = "❌ Username already exists!";
    } else {
        if ($conn->query("INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')")) {
            $message = "✅ User added successfully!";
        } else {
            $message = "❌ Error adding user!";
        }
    }
}

// DELETE USER
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id == 1) {
        $message = "❌ You cannot delete the main admin!";
    } else {
        $conn->query("DELETE FROM users WHERE id=$id");
        $message = "✅ User deleted successfully!";
    }
}

// EDIT USER
if (isset($_POST['edit_user'])) {
    $id = intval($_POST['id']);
    $username = $conn->real_escape_string($_POST['username']);
    $role = $conn->real_escape_string($_POST['role']);

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET username='$username', password='$password', role='$role' WHERE id=$id");
    } else {
        $conn->query("UPDATE users SET username='$username', role='$role' WHERE id=$id");
    }
    $message = "✅ User updated successfully!";
}

// Fetch all users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; margin:0; padding:0; }
        .container { max-width: 900px; margin: 40px auto; background: white; padding: 20px; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: left; }
        th { background: #3498db; color: white; }
        a.button, button { display: inline-block; padding: 8px 12px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; cursor: pointer; }
        a.button:hover, button:hover { background: #2980b9; }
        .delete-btn { background: #e74c3c; }
        .delete-btn:hover { background: #c0392b; }
        .message { padding: 10px; margin-bottom: 10px; border-radius: 5px; }
        .success { background: #2ecc71; color: white; }
        .error { background: #e74c3c; color: white; }
        form.inline { display: inline; }
        input, select { padding: 5px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Manage Users</h2>
    <p><a href="index.php" class="button">⬅ Back to Dashboard</a></p>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo strpos($message, '✅') !== false ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <h3>Add New User</h3>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="text" name="password" placeholder="Password" required>
        <select name="role">
            <option value="user">User</option>
            <option value="manager">Manager</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit" name="add_user">Add User</button>
    </form>

    <h3>Existing Users</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Created At</th>
            <th colspan="2">Actions</th>
        </tr>
        <?php while ($row = $users->fetch_assoc()): ?>
            <tr>
                <form method="POST" class="inline">
                    <td><?php echo $row['id']; ?></td>
                    <td>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($row['username']); ?>" <?php echo ($row['id'] == 1) ? 'readonly' : ''; ?>>
                    </td>
                    <td>
                        <select name="role" <?php echo ($row['id'] == 1) ? 'disabled' : ''; ?>>
                            <option value="user" <?php if ($row['role'] == 'user') echo 'selected'; ?>>User</option>
                            <option value="manager" <?php if ($row['role'] == 'manager') echo 'selected'; ?>>Manager</option>
                            <option value="admin" <?php if ($row['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                        </select>
                    </td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <?php if ($row['id'] != 1): ?>
                            <input type="text" name="password" placeholder="New Password">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                            <button type="submit" name="edit_user">Save</button>
                        <?php else: ?>
                            <span style="color: gray;">Main Admin</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($row['id'] != 1): ?>
                            <a href="?delete=<?php echo $row['id']; ?>" class="button delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                        <?php endif; ?>
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
