<?php
// backend/register_process.php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);
    $city     = mysqli_real_escape_string($conn, $_POST['city']);
    $area     = mysqli_real_escape_string($conn, $_POST['area']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);
    $password = $_POST['password'];

    $check = "SELECT id FROM users WHERE email = '$email'";
    if (mysqli_num_rows(mysqli_query($conn, $check)) > 0) {
        header("Location: ../register.php?error=email_exists");
        exit();
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, phone, password, role, city, area, address, status) 
            VALUES ('$name', '$email', '$phone', '$hashed', '$role', '$city', '$area', '$address', 'pending')";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../login.php?success=registered");
    } else {
        header("Location: ../register.php?error=registration_failed");
    }
}
?>