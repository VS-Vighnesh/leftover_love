<?php
include 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Auto-expire food posts
mysqli_query($conn, "UPDATE food_posts SET is_expired = 1 WHERE expiry_datetime < NOW() AND is_expired = 0");

$pending_users = mysqli_query($conn, "SELECT * FROM users WHERE status = 'pending' ORDER BY created_at DESC");
$pending_count = mysqli_num_rows($pending_users);
// Reset pointer
$pending_users = mysqli_query($conn, "SELECT * FROM users WHERE status = 'pending' ORDER BY created_at DESC");

$requests_sql = "SELECT r.*, fp.food_name, u1.name as receiver_name, u2.name as restaurant_name 
                 FROM requests r 
                 JOIN food_posts fp ON r.food_id = fp.id 
                 JOIN users u1 ON r.receiver_id = u1.id 
                 JOIN users u2 ON fp.restaurant_id = u2.id 
                 ORDER BY r.requested_at DESC";
$all_requests = mysqli_query($conn, $requests_sql);
$requests_count_res = mysqli_query($conn, "SELECT COUNT(*) as c FROM requests WHERE status='pending'");
$pending_requests_count = mysqli_fetch_assoc($requests_count_res)['c'];

$total_users       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE status = 'approved'"))['count'];
$total_restaurants = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'restaurant' AND status = 'approved'"))['count'];
$total_receivers   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'receiver' AND status = 'approved'"))['count'];
$total_food_posts  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM food_posts WHERE is_expired = 0"))['count'];

// Unread messages for admin
$unread_msgs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM messages WHERE user_id = {$_SESSION['user_id']} AND is_read = 0"))['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Leftover_Love</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="dashboard-layout">

    <!-- ========== SIDEBAR ========== -->
    <aside class="sidebar" id="sidebar">
        <a href="index.html" class="sidebar-brand">
            <span class="logo-icon">🍜</span>
            <span class="logo-text">Leftover_<span class="highlight">Love</span></span>
        </a>

        <div class="sidebar-user">
            <div class="sidebar-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
            <div class="sidebar-user-info">
                <span class="sidebar-user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <span class="sidebar-user-role">🛡️ Administrator</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section-label">Main</div>
            <a href="admin_dashboard.php" class="active">
                <span class="nav-icon">📊</span>
                <span class="nav-label">Dashboard</span>
            </a>

            <div class="sidebar-section-label">Management</div>
            <a href="admin_dashboard.php#pending-users">
                <span class="nav-icon">👥</span>
                <span class="nav-label">Pending Users</span>
                <?php if($pending_count > 0): ?>
                    <span class="nav-badge"><?php echo $pending_count; ?></span>
                <?php endif; ?>
            </a>
            <a href="admin_dashboard.php#food-requests">
                <span class="nav-icon">🍱</span>
                <span class="nav-label">Food Requests</span>
                <?php if($pending_requests_count > 0): ?>
                    <span class="nav-badge"><?php echo $pending_requests_count; ?></span>
                <?php endif; ?>
            </a>
            <a href="admin_dashboard.php#all-users">
                <span class="nav-icon">🏢</span>
                <span class="nav-label">All Users</span>
            </a>
            <a href="admin_dashboard.php#food-listings">
                <span class="nav-icon">📋</span>
                <span class="nav-label">Food Listings</span>
            </a>

            <div class="sidebar-section-label">Communication</div>
            <a href="admin_messages.php">
                <span class="nav-icon">💬</span>
                <span class="nav-label">Send Messages</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="backend/logout.php">
                <span>🚪</span> Logout
            </a>
        </div>
    </aside>

    <!-- ========== MAIN CONTENT ========== -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
                <h1>Admin Dashboard</h1>
                <p>Manage your platform</p>
            </div>
            <div class="topbar-right">
                <button id="themeToggle" class="theme-toggle" aria-label="Toggle theme">🌙</button>
                <div class="topbar-user">
                    <div class="topbar-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
                    <div class="topbar-user-info">
                        <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Body -->
        <div class="page-body">
            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <h2>👋 Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
                <p>Here's what's happening on the platform today.</p>
            </div>

            <!-- Alerts -->
            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    ✅ <?php
                        if($_GET['success'] == 'user_approved') echo 'User approved successfully! Notification sent.';
                        if($_GET['success'] == 'request_approved') echo 'Food request approved successfully!';
                        if($_GET['success'] == 'message_sent') echo 'Message sent successfully!';
                    ?>
                </div>
            <?php endif; ?>

            <!-- Stats Row -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-card-icon orange">👥</div>
                    <div class="stat-card-info">
                        <div class="stat-label">Total Users</div>
                        <div class="stat-value"><?php echo $total_users; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon green">🏪</div>
                    <div class="stat-card-info">
                        <div class="stat-label">Restaurants</div>
                        <div class="stat-value"><?php echo $total_restaurants; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon blue">🏠</div>
                    <div class="stat-card-info">
                        <div class="stat-label">Receivers</div>
                        <div class="stat-value"><?php echo $total_receivers; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon red">🍱</div>
                    <div class="stat-card-info">
                        <div class="stat-label">Active Posts</div>
                        <div class="stat-value"><?php echo $total_food_posts; ?></div>
                    </div>
                </div>
            </div>

            <!-- Pending Users -->
            <div class="dashboard-card" id="pending-users">
                <div class="card-header">
                    <div class="card-title">⏳ Pending User Approvals
                        <?php if($pending_count > 0): ?>
                            <span class="status-badge status-pending"><?php echo $pending_count; ?> pending</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if(mysqli_num_rows($pending_users) > 0): ?>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>City</th>
                                    <th>Phone</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($user = mysqli_fetch_assoc($pending_users)): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($user['name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td>
                                            <span class="status-badge <?php echo $user['role']=='restaurant' ? 'status-approved' : 'status-pending'; ?>">
                                                <?php echo $user['role']=='restaurant' ? '🏪 Restaurant' : '🏠 Receiver'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['city']); ?></td>
                                        <td><?php echo htmlspecialchars($user['phone']); ?></td>
                                        <td>
                                            <a href="backend/approve_user.php?id=<?php echo $user['id']; ?>" 
                                               class="btn-primary" style="padding: 8px 18px; font-size: 13px;">
                                                ✅ Approve
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="text-align:center;color:#666;padding:30px;">🎉 No pending approvals.</p>
                <?php endif; ?>
            </div>

            <!-- Food Requests -->
            <div class="dashboard-card" id="food-requests">
                <div class="card-header">
                    <div class="card-title">🍱 Food Requests
                        <?php if($pending_requests_count > 0): ?>
                            <span class="status-badge status-pending"><?php echo $pending_requests_count; ?> pending</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if(mysqli_num_rows($all_requests) > 0): ?>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Food Item</th>
                                    <th>Restaurant</th>
                                    <th>Receiver</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($request = mysqli_fetch_assoc($all_requests)): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($request['food_name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($request['restaurant_name']); ?></td>
                                        <td><?php echo htmlspecialchars($request['receiver_name']); ?></td>
                                        <td><span class="status-badge status-<?php echo $request['status']; ?>"><?php echo ucfirst($request['status']); ?></span></td>
                                        <td>
                                            <?php if($request['status'] == 'pending'): ?>
                                                <a href="backend/approve_request.php?id=<?php echo $request['id']; ?>" 
                                                   class="btn-primary" style="padding: 8px 18px; font-size: 13px;">
                                                    ✅ Approve
                                                </a>
                                            <?php else: ?>
                                                <span style="color:#00b894;font-weight:bold;">✓ Done</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="text-align:center;color:#666;padding:30px;">No food requests yet.</p>
                <?php endif; ?>
            </div>

            <!-- All Users Table -->
            <div class="dashboard-card" id="all-users">
                <div class="card-header">
                    <div class="card-title">🏢 All Approved Users</div>
                </div>
                <?php
                $all_users = mysqli_query($conn, "SELECT * FROM users WHERE status='approved' AND role != 'admin' ORDER BY role, name");
                ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>City</th>
                                <th>Joined</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($u = mysqli_fetch_assoc($all_users)): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($u['name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td><span class="status-badge <?php echo $u['role']=='restaurant'?'status-approved':'status-pending'; ?>">
                                        <?php echo $u['role']=='restaurant'?'🏪 Restaurant':'🏠 Receiver'; ?>
                                    </span></td>
                                    <td><?php echo htmlspecialchars($u['city']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                                    <td>
                                        <a href="admin_messages.php?to=<?php echo $u['id']; ?>&name=<?php echo urlencode($u['name']); ?>" 
                                           class="btn-primary" style="padding:6px 14px;font-size:12px;">
                                            💬 Message
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Active Food Listings -->
            <div class="dashboard-card" id="food-listings">
                <div class="card-header">
                    <div class="card-title">📋 Active Food Listings</div>
                </div>
                <?php
                $active_food = mysqli_query($conn, "SELECT fp.*, u.name as restaurant_name FROM food_posts fp JOIN users u ON fp.restaurant_id = u.id WHERE fp.is_expired = 0 ORDER BY fp.created_at DESC LIMIT 20");
                ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Food Name</th>
                                <th>Restaurant</th>
                                <th>City</th>
                                <th>Qty</th>
                                <th>Expires</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($active_food) > 0): ?>
                                <?php while($f = mysqli_fetch_assoc($active_food)): ?>
                                    <?php
                                    $now = time();
                                    $exp = strtotime($f['expiry_datetime']);
                                    $diff_mins = ($exp - $now) / 60;
                                    if ($diff_mins < 0) {
                                        $expiry_class = 'expired';
                                        $expiry_label = 'Expired';
                                    } elseif ($diff_mins < 60) {
                                        $expiry_class = 'urgent';
                                        $expiry_label = 'Expires < 1hr';
                                    } elseif ($diff_mins < 180) {
                                        $expiry_class = 'warning';
                                        $expiry_label = 'Expires soon';
                                    } else {
                                        $expiry_class = 'fresh';
                                        $expiry_label = 'Fresh';
                                    }
                                    ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($f['food_name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($f['restaurant_name']); ?></td>
                                        <td><?php echo htmlspecialchars($f['city']); ?></td>
                                        <td><?php echo htmlspecialchars($f['quantity']); ?></td>
                                        <td><?php echo date('M d, h:i A', strtotime($f['expiry_datetime'])); ?></td>
                                        <td><span class="expiry-tag <?php echo $expiry_class; ?>"><?php echo $expiry_label; ?></span></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align:center;padding:30px;color:#666;">No active food listings.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div><!-- /page-body -->
    </div><!-- /main-content -->
</div><!-- /dashboard-layout -->

<script src="js/theme.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}
</script>
</body>
</html>