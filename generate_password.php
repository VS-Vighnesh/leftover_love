<?php
// Password Hash Generator
$password = "admin123";
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: " . $password . "<br>";
echo "Hash: " . $hash . "<br><br>";

echo "Copy this SQL query and run it in phpMyAdmin:<br><br>";
echo "<textarea style='width:100%; height:200px;'>";
echo "DELETE FROM users WHERE email = 'admin@leftoverlove.org';

INSERT INTO users (name, email, phone, password, role, city, area, address, status) VALUES
('Admin', 'admin@leftoverlove.org', '+91 98765 43210', '$hash', 'admin', 'Mumbai', 'Andheri', 'Admin Office, Mumbai', 'approved');";
echo "</textarea>";
?>