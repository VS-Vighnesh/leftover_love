<?php
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'receiver') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = (int)$_SESSION['user_id'];
    $food_id = (int)$_POST['food_id'];

    if ($food_id <= 0) {
        header("Location: ../receiver_dashboard.php?error=request_failed");
        exit();
    }

    // Already requested?
    $check = mysqli_query($conn, "SELECT id FROM requests WHERE food_id = $food_id AND receiver_id = $user_id");
    if (mysqli_num_rows($check) > 0) {
        header("Location: ../receiver_dashboard.php?error=already_requested");
        exit();
    }

    // Food still valid?
    $food_res = mysqli_query($conn, "SELECT * FROM food_posts WHERE id = $food_id AND is_expired = 0");
    if (mysqli_num_rows($food_res) == 0) {
        header("Location: ../receiver_dashboard.php?error=food_expired");
        exit();
    }

    $sql = "INSERT INTO requests (food_id, receiver_id, status, requested_at) VALUES ($food_id, $user_id, 'pending', NOW())";
    if (mysqli_query($conn, $sql)) {
        header("Location: ../receiver_dashboard.php?success=requested");
    } else {
        header("Location: ../receiver_dashboard.php?error=request_failed");
    }
} else {
    header("Location: ../receiver_dashboard.php");
}
exit();