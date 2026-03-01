<?php
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $request_id = (int)$_GET['id'];

    $res = mysqli_query($conn, "SELECT r.*, fp.food_name, fp.quantity, fp.id as fp_id,
        u1.name as receiver_name, u2.name as restaurant_name, 
        u2.address as restaurant_address, u2.phone as restaurant_phone
        FROM requests r
        JOIN food_posts fp ON r.food_id = fp.id
        JOIN users u1 ON r.receiver_id = u1.id
        JOIN users u2 ON fp.restaurant_id = u2.id
        WHERE r.id = $request_id");
    $req = mysqli_fetch_assoc($res);

    if ($req) {
        // 1. Approve this request
        mysqli_query($conn, "UPDATE requests SET status = 'approved' WHERE id = $request_id");

        // 2. Mark the food post as expired so it's removed from all listings
        $food_id = (int)$req['fp_id'];
        mysqli_query($conn, "UPDATE food_posts SET is_expired = 1 WHERE id = $food_id");

        // 3. Reject all other pending requests for the same food (it's taken)
        mysqli_query($conn, "UPDATE requests SET status = 'rejected' WHERE food_id = $food_id AND id != $request_id AND status = 'pending'");

        // 4. Notify the approved receiver
        $receiver_id = (int)$req['receiver_id'];
        $title = mysqli_real_escape_string($conn, "Your food request has been approved! 🎉");
        $body  = mysqli_real_escape_string($conn,
            "Dear " . $req['receiver_name'] . ",\n\n" .
            "🎉 Great news! Your request for the following food has been approved:\n\n" .
            "🍱 Food: " . $req['food_name'] . "\n" .
            "📦 Quantity: " . $req['quantity'] . "\n" .
            "🏪 Restaurant: " . $req['restaurant_name'] . "\n" .
            "📍 Address: " . $req['restaurant_address'] . "\n" .
            "📞 Phone: " . $req['restaurant_phone'] . "\n\n" .
            "Please coordinate with the restaurant for pickup at your earliest convenience.\n\n" .
            "Thank you for using Leftover_Love! ♥\n\n" .
            "— Team Leftover_Love"
        );
        mysqli_query($conn, "INSERT INTO messages (user_id, type, title, body) VALUES ($receiver_id, 'request_approved', '$title', '$body')");

        header("Location: ../admin_dashboard.php?success=request_approved");
    } else {
        header("Location: ../admin_dashboard.php?error=not_found");
    }
} else {
    header("Location: ../admin_dashboard.php");
}
?>