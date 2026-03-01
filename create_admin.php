<?php
include 'config/db.php';

// Delete existing admin
mysqli_query($conn, "DELETE FROM users WHERE email = 'admin@leftoverlove.org'");

// Create new admin with correct password
$password = password_hash("admin123", PASSWORD_DEFAULT);

$sql = "INSERT INTO users (name, email, phone, password, role, city, area, address, status) VALUES
('Admin', 'admin@leftoverlove.org', '+91 98765 43210', '$password', 'admin', 'Mumbai', 'Andheri', 'Admin Office, Mumbai', 'approved')";

if(mysqli_query($conn, $sql)) {
    echo "Admin account created successfully!<br>";
    echo "Email: admin@leftoverlove.org<br>";
    echo "Password: admin123<br><br>";
    echo "<a href='login.php'>Go to Login</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>