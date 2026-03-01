<?php
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'restaurant') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id      = $_SESSION['user_id'];
    $food_name    = mysqli_real_escape_string($conn, $_POST['food_name']);
    $quantity     = mysqli_real_escape_string($conn, $_POST['quantity']);
    $expiry_hours = (int)($_POST['expiry_hours'] ?? 4);
    $city         = $_SESSION['user_city'];
    $area         = $_SESSION['user_area'];

    // Clamp to 1–24 hours
    if ($expiry_hours < 1)  $expiry_hours = 1;
    if ($expiry_hours > 24) $expiry_hours = 24;

    // Human-readable label
    $expiry_label = $expiry_hours == 1 ? '1 Hour' : "$expiry_hours Hours";

    // Calculate expiry datetime in IST using MySQL (already set to +05:30 in db.php)
    // We use NOW() from MySQL which is already in IST after SET time_zone
    $expiry_result   = mysqli_query($conn, "SELECT DATE_ADD(NOW(), INTERVAL $expiry_hours HOUR) as expiry_dt");
    $expiry_row      = mysqli_fetch_assoc($expiry_result);
    $expiry_datetime = $expiry_row['expiry_dt'];

    // Handle file upload
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($file_extension, $allowed) && $_FILES['image']['size'] < 5000000) {
            $image_name  = time() . '_' . uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $image_name;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                header("Location: ../restaurant_dashboard.php?error=upload_failed");
                exit();
            }
        } else {
            header("Location: ../restaurant_dashboard.php?error=upload_failed");
            exit();
        }
    }

    // Insert food post — use MySQL NOW() so created_at is also in IST
    $food_name_esc    = mysqli_real_escape_string($conn, $food_name);
    $quantity_esc     = mysqli_real_escape_string($conn, $quantity);
    $expiry_label_esc = mysqli_real_escape_string($conn, $expiry_label);
    $city_esc         = mysqli_real_escape_string($conn, $city);
    $area_esc         = mysqli_real_escape_string($conn, $area);
    $image_esc        = mysqli_real_escape_string($conn, $image_name);

    $sql = "INSERT INTO food_posts (restaurant_id, food_name, quantity, expiry_time, expiry_datetime, image, city, area, is_expired, created_at) 
            VALUES ($user_id, '$food_name_esc', '$quantity_esc', '$expiry_label_esc', '$expiry_datetime', '$image_esc', '$city_esc', '$area_esc', 0, NOW())";

    if (mysqli_query($conn, $sql)) {
        $food_id   = mysqli_insert_id($conn);
        $rest_name = mysqli_real_escape_string($conn, $_SESSION['user_name']);
        $msg_title = mysqli_real_escape_string($conn, "New Food Available in $city: $food_name 🍱");

        // Notify all approved receivers in the same city
        $receivers = mysqli_query($conn, "SELECT id, name FROM users WHERE role='receiver' AND status='approved' AND city='$city_esc'");
        while ($r = mysqli_fetch_assoc($receivers)) {
            $rid      = (int)$r['id'];
            $msg_body = mysqli_real_escape_string($conn,
                "Dear " . $r['name'] . ",\n\n" .
                "🍱 " . $_SESSION['user_name'] . " has just posted a new food donation in your city!\n\n" .
                "Food: $food_name\n" .
                "Quantity: $quantity\n" .
                "Fresh for: $expiry_label\n" .
                "Area: $area, $city\n\n" .
                "Log in to Leftover_Love to request this food before it expires.\n\n" .
                "— Team Leftover_Love"
            );
            mysqli_query($conn, "INSERT INTO messages (user_id, type, title, body) VALUES ($rid, 'food_posted', '$msg_title', '$msg_body')");
        }

        header("Location: ../restaurant_dashboard.php?success=uploaded");
    } else {
        header("Location: ../restaurant_dashboard.php?error=upload_failed");
    }
}
?>