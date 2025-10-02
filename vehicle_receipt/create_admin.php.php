<?php
include 'db.php';

// Default accounts
$defaultUsers = [
    ['admin', 'admin123', 'admin'],
    ['manager', 'manager123', 'manager'],
    ['user', 'user123', 'user']
];

foreach ($defaultUsers as $u) {
    $username = $u[0];
    $plainPass = $u[1];
    $role = $u[2];

    // Check if user exists
    $check = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($check->num_rows == 0) {
        $hashedPass = password_hash($plainPass, PASSWORD_DEFAULT);
        $conn->query("INSERT INTO users (username, password, role) VALUES ('$username', '$hashedPass', '$role')");
        echo "✅ Created: $username / $plainPass ($role)<br>";
    } else {
        echo "⚠ Skipped: $username already exists<br>";
    }
}

echo "<br>🎯 Done!";
?>
