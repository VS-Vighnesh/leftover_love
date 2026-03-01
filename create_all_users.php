<?php
// ============================================
// CREATE ALL USERS WITH PROPER PASSWORD HASHING
// ============================================

include 'config/db.php';

// Clear existing users
mysqli_query($conn, "DELETE FROM users");
mysqli_query($conn, "ALTER TABLE users AUTO_INCREMENT = 1");

echo "<h2>Creating All Users...</h2>";
echo "<hr>";

// Array of all users with their credentials
$users = [
    // ADMIN
    [
        'name' => 'Admin',
        'email' => 'admin@leftoverlove.org',
        'password' => 'admin123',
        'phone' => '+91 98765 43210',
        'role' => 'admin',
        'city' => 'Mumbai',
        'area' => 'Andheri',
        'address' => 'Admin Office, Andheri West, Mumbai'
    ],
    
    // RESTAURANTS
    [
        'name' => 'Taj Palace Restaurant',
        'email' => 'taj@restaurant.com',
        'password' => 'taj123',
        'phone' => '+91 98765 11111',
        'role' => 'restaurant',
        'city' => 'Mumbai',
        'area' => 'Bandra',
        'address' => '45 Linking Road, Bandra West, Mumbai - 400050'
    ],
    [
        'name' => 'Golden Dragon Chinese',
        'email' => 'golden@restaurant.com',
        'password' => 'golden123',
        'phone' => '+91 98765 22222',
        'role' => 'restaurant',
        'city' => 'Mumbai',
        'area' => 'Andheri',
        'address' => '12 SV Road, Andheri West, Mumbai - 400058'
    ],
    [
        'name' => 'Spice Garden Indian Cuisine',
        'email' => 'spice@restaurant.com',
        'password' => 'spice123',
        'phone' => '+91 98765 33333',
        'role' => 'restaurant',
        'city' => 'Mumbai',
        'area' => 'Juhu',
        'address' => '78 Juhu Tara Road, Juhu, Mumbai - 400049'
    ],
    [
        'name' => 'Mediterranean Delight',
        'email' => 'mediterranean@restaurant.com',
        'password' => 'mediterranean123',
        'phone' => '+91 98765 44444',
        'role' => 'restaurant',
        'city' => 'Delhi',
        'area' => 'Connaught Place',
        'address' => '23 Connaught Place, New Delhi - 110001'
    ],
    [
        'name' => 'Punjabi Haveli Dhaba',
        'email' => 'punjabi@restaurant.com',
        'password' => 'punjabi123',
        'phone' => '+91 98765 55555',
        'role' => 'restaurant',
        'city' => 'Delhi',
        'area' => 'Karol Bagh',
        'address' => '56 Ajmal Khan Road, Karol Bagh, New Delhi - 110005'
    ],
    [
        'name' => 'Coastal Kitchen Seafood',
        'email' => 'coastal@restaurant.com',
        'password' => 'coastal123',
        'phone' => '+91 98765 66666',
        'role' => 'restaurant',
        'city' => 'Mumbai',
        'area' => 'Worli',
        'address' => '34 Annie Besant Road, Worli, Mumbai - 400018'
    ],
    [
        'name' => 'Royal Biryani House',
        'email' => 'royal@restaurant.com',
        'password' => 'royal123',
        'phone' => '+91 98765 77777',
        'role' => 'restaurant',
        'city' => 'Bangalore',
        'area' => 'Indiranagar',
        'address' => '89 100 Feet Road, Indiranagar, Bangalore - 560038'
    ],
    [
        'name' => 'South Indian Delicacies',
        'email' => 'south@restaurant.com',
        'password' => 'south123',
        'phone' => '+91 98765 88888',
        'role' => 'restaurant',
        'city' => 'Bangalore',
        'area' => 'Koramangala',
        'address' => '45 5th Block, Koramangala, Bangalore - 560095'
    ],
    [
        'name' => 'Italian Bistro Pizza',
        'email' => 'italian@restaurant.com',
        'password' => 'italian123',
        'phone' => '+91 98765 99999',
        'role' => 'restaurant',
        'city' => 'Pune',
        'area' => 'Koregaon Park',
        'address' => '12 North Main Road, Koregaon Park, Pune - 411001'
    ],
    [
        'name' => 'Maharaja Thali Restaurant',
        'email' => 'maharaja@restaurant.com',
        'password' => 'maharaja123',
        'phone' => '+91 98765 10101',
        'role' => 'restaurant',
        'city' => 'Pune',
        'area' => 'Shivajinagar',
        'address' => '67 FC Road, Shivajinagar, Pune - 411004'
    ],
    
    // OLD AGE HOMES / ORPHANAGES
    [
        'name' => 'Hope Foundation Orphanage',
        'email' => 'hope@homes.com',
        'password' => 'hope123',
        'phone' => '+91 98765 20101',
        'role' => 'receiver',
        'city' => 'Mumbai',
        'area' => 'Bandra',
        'address' => '123 Hill Road, Bandra West, Mumbai - 400050'
    ],
    [
        'name' => 'Golden Years Old Age Home',
        'email' => 'golden@homes.com',
        'password' => 'golden123',
        'phone' => '+91 98765 20202',
        'role' => 'receiver',
        'city' => 'Mumbai',
        'area' => 'Andheri',
        'address' => '456 JP Road, Andheri West, Mumbai - 400058'
    ],
    [
        'name' => 'Little Angels Orphanage',
        'email' => 'little@homes.com',
        'password' => 'little123',
        'phone' => '+91 98765 30303',
        'role' => 'receiver',
        'city' => 'Mumbai',
        'area' => 'Juhu',
        'address' => '89 JVPD Scheme, Juhu, Mumbai - 400049'
    ],
    [
        'name' => 'Sunset Senior Care Center',
        'email' => 'sunset@homes.com',
        'password' => 'sunset123',
        'phone' => '+91 98765 40404',
        'role' => 'receiver',
        'city' => 'Delhi',
        'area' => 'Connaught Place',
        'address' => '34 Barakhamba Road, New Delhi - 110001'
    ],
    [
        'name' => 'Care Share Orphanage',
        'email' => 'care@homes.com',
        'password' => 'care123',
        'phone' => '+91 98765 50505',
        'role' => 'receiver',
        'city' => 'Delhi',
        'area' => 'Karol Bagh',
        'address' => '78 Pusa Road, Karol Bagh, New Delhi - 110005'
    ],
    [
        'name' => 'Serenity Old Age Sanctuary',
        'email' => 'serenity@homes.com',
        'password' => 'serenity123',
        'phone' => '+91 98765 60606',
        'role' => 'receiver',
        'city' => 'Mumbai',
        'area' => 'Worli',
        'address' => '12 Dr Annie Besant Road, Worli, Mumbai - 400018'
    ],
    [
        'name' => 'Bright Future Children Home',
        'email' => 'bright@homes.com',
        'password' => 'bright123',
        'phone' => '+91 98765 70707',
        'role' => 'receiver',
        'city' => 'Bangalore',
        'area' => 'Indiranagar',
        'address' => '56 12th Main Road, Indiranagar, Bangalore - 560038'
    ],
    [
        'name' => 'Grace Elder Care Home',
        'email' => 'grace@homes.com',
        'password' => 'grace123',
        'phone' => '+91 98765 80808',
        'role' => 'receiver',
        'city' => 'Bangalore',
        'area' => 'Koramangala',
        'address' => '23 6th Block, Koramangala, Bangalore - 560095'
    ],
    [
        'name' => 'Rainbow Kids Orphanage',
        'email' => 'rainbow@homes.com',
        'password' => 'rainbow123',
        'phone' => '+91 98765 90909',
        'role' => 'receiver',
        'city' => 'Pune',
        'area' => 'Koregaon Park',
        'address' => '45 Lane 5, Koregaon Park, Pune - 411001'
    ],
    [
        'name' => 'Harmony Senior Living',
        'email' => 'harmony@homes.com',
        'password' => 'harmony123',
        'phone' => '+91 98765 11011',
        'role' => 'receiver',
        'city' => 'Pune',
        'area' => 'Shivajinagar',
        'address' => '90 Bajirao Road, Shivajinagar, Pune - 411004'
    ]
];

// Insert all users
$success_count = 0;
$error_count = 0;

echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #4CAF50; color: white;'>
        <th>Name</th>
        <th>Email</th>
        <th>Password</th>
        <th>Role</th>
        <th>Status</th>
      </tr>";

foreach ($users as $user) {
    $hashed_password = password_hash($user['password'], PASSWORD_DEFAULT);
    
    $stmt = mysqli_prepare($conn, 
        "INSERT INTO users (name, email, phone, password, role, city, area, address, status) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'approved')"
    );
    
    mysqli_stmt_bind_param($stmt, "ssssssss", 
        $user['name'],
        $user['email'],
        $user['phone'],
        $hashed_password,
        $user['role'],
        $user['city'],
        $user['area'],
        $user['address']
    );
    
    if (mysqli_stmt_execute($stmt)) {
        $success_count++;
        $status = "<span style='color: green;'>✓ SUCCESS</span>";
    } else {
        $error_count++;
        $status = "<span style='color: red;'>✗ FAILED</span>";
    }
    
    mysqli_stmt_close($stmt);
    
    echo "<tr>
            <td>{$user['name']}</td>
            <td><strong>{$user['email']}</strong></td>
            <td><code>{$user['password']}</code></td>
            <td>{$user['role']}</td>
            <td>{$status}</td>
          </tr>";
}

echo "</table>";

echo "<hr>";
echo "<h3>Summary:</h3>";
echo "<p>✓ Successfully created: <strong>{$success_count}</strong> users</p>";
echo "<p>✗ Failed: <strong>{$error_count}</strong> users</p>";

echo "<hr>";
echo "<h3>🎉 All Done! You can now login with any of these credentials:</h3>";
echo "<ul>";
echo "<li><strong>Admin:</strong> admin@leftoverlove.org / admin123</li>";
echo "<li><strong>Restaurant Example:</strong> taj@restaurant.com / taj123</li>";
echo "<li><strong>Receiver Example:</strong> hope@homes.com / hope123</li>";
echo "</ul>";

echo "<hr>";
echo "<p><a href='login.php' style='background: #4CAF50; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px;'>Go to Login Page</a></p>";

echo "<hr>";
echo "<p style='color: red;'><strong>IMPORTANT:</strong> Delete this file (create_all_users.php) after running it for security!</p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users Created Successfully</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        h2 { color: #333; }
        code {
            background: #f0f0f0;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
        table {
            background: white;
            margin: 20px 0;
        }
    </style>
</head>
<body>
</body>
</html>