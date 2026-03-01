<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql    = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            if ($user['status'] == 'pending') {
                header("Location: ../login.php?error=pending");
                exit();
            }

            $_SESSION['user_id']      = $user['id'];
            $_SESSION['user_name']    = $user['name'];
            $_SESSION['user_email']   = $user['email'];
            $_SESSION['user_role']    = $user['role'];
            $_SESSION['user_city']    = $user['city'];
            $_SESSION['user_area']    = $user['area'];
            $_SESSION['user_address'] = $user['address'];
            $_SESSION['user_phone']   = $user['phone'];

            if ($user['role'] == 'admin') {
                header("Location: ../admin_dashboard.php");
            } elseif ($user['role'] == 'restaurant') {
                header("Location: ../restaurant_dashboard.php");
            } else {
                header("Location: ../receiver_dashboard.php");
            }
        } else {
            header("Location: ../login.php?error=invalid");
        }
    } else {
        header("Location: ../login.php?error=invalid");
    }
}
?>