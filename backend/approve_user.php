<?php
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $user_id = (int)$_GET['id'];
    $user_res = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
    $user = mysqli_fetch_assoc($user_res);

    if ($user) {
        mysqli_query($conn, "UPDATE users SET status = 'approved' WHERE id = $user_id");

        $role_label = $user['role'] == 'restaurant' ? 'restaurant partner' : 'receiver partner';
        $role_emoji = $user['role'] == 'restaurant' ? '🏪' : '🏠';
        $name  = $user['name'];
        $city  = $user['city'];
        $area  = $user['area'];

        $title = "Your Leftover_Love account has been approved! ✅";
        $body  = "Dear $name,\n\n" .
                 "Great news! $role_emoji Your registration as a $role_label on Leftover_Love has been approved.\n\n" .
                 "You can now log in and start ";
        $body .= $user['role'] == 'restaurant'
                 ? "posting your surplus food donations to help communities in $city."
                 : "browsing food donations available in $city and submitting requests.";
        $body .= "\n\n📍 Your location: $area, $city\n\n" .
                 "Thank you for joining our mission! ♥\n\n— Team Leftover_Love";

        $title_esc = mysqli_real_escape_string($conn, $title);
        $body_esc  = mysqli_real_escape_string($conn, $body);

        mysqli_query($conn, "INSERT INTO messages (user_id, type, title, body) VALUES ($user_id, 'approval', '$title_esc', '$body_esc')");

        header("Location: ../admin_dashboard.php?success=user_approved");
    } else {
        header("Location: ../admin_dashboard.php?error=user_not_found");
    }
} else {
    header("Location: ../admin_dashboard.php");
}
?>