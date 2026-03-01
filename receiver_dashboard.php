<?php
include 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'receiver') {
    header("Location: login.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_city = $_SESSION['user_city'];
$user_area = $_SESSION['user_area'];

mysqli_query($conn, "UPDATE food_posts SET is_expired = 1 WHERE expiry_datetime < NOW() AND is_expired = 0");

$city_esc   = mysqli_real_escape_string($conn, $user_city);
$food_posts = mysqli_query($conn, "SELECT fp.*, u.name as restaurant_name, u.address as restaurant_address, u.phone as restaurant_phone 
    FROM food_posts fp 
    JOIN users u ON fp.restaurant_id = u.id 
    WHERE fp.city = '$city_esc' AND fp.is_expired = 0
    ORDER BY fp.created_at DESC");

$requests = mysqli_query($conn, "SELECT r.*, fp.food_name, fp.image, fp.quantity, u.name as restaurant_name 
    FROM requests r 
    JOIN food_posts fp ON r.food_id = fp.id 
    JOIN users u ON fp.restaurant_id = u.id 
    WHERE r.receiver_id = $user_id 
    ORDER BY r.requested_at DESC");

$unread_msgs       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM messages WHERE user_id = $user_id AND is_read = 0"))['c'];
$all_msgs          = mysqli_query($conn, "SELECT * FROM messages WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 10");
$total_requests    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM requests WHERE receiver_id = $user_id"))['c'];
$approved_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM requests WHERE receiver_id = $user_id AND status='approved'"))['c'];
$pending_requests  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM requests WHERE receiver_id = $user_id AND status='pending'"))['c'];
$available_food    = mysqli_num_rows($food_posts);

mysqli_query($conn, "UPDATE messages SET is_read = 1 WHERE user_id = $user_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receiver Dashboard - Leftover_Love</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .request-form-btn {
            display: block;
            width: 100%;
            margin-top: 12px;
            padding: 12px;
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
        }
        .request-form-btn:hover {
            background: linear-gradient(135deg, #e67e22, #d35400);
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
<div class="dashboard-layout">
    <aside class="sidebar" id="sidebar">
        <a href="index.html" class="sidebar-brand">
            <span class="logo-icon">🍜</span>
            <span class="logo-text">Leftover_<span class="highlight">Love</span></span>
        </a>
        <div class="sidebar-user">
            <div class="sidebar-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
            <div class="sidebar-user-info">
                <span class="sidebar-user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <span class="sidebar-user-role">🏠 Receiver</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="sidebar-section-label">Main</div>
            <a href="receiver_dashboard.php" class="active"><span class="nav-icon">📊</span><span class="nav-label">Dashboard</span></a>
            <div class="sidebar-section-label">Food</div>
            <a href="#available-food"><span class="nav-icon">🍱</span><span class="nav-label">Available Food</span>
                <?php if($available_food > 0): ?><span class="nav-badge"><?php echo $available_food; ?></span><?php endif; ?>
            </a>
            <a href="#my-requests"><span class="nav-icon">📬</span><span class="nav-label">My Requests</span>
                <?php if($pending_requests > 0): ?><span class="nav-badge"><?php echo $pending_requests; ?></span><?php endif; ?>
            </a>
            <div class="sidebar-section-label">Account</div>
            <a href="#messages"><span class="nav-icon">💬</span><span class="nav-label">Messages</span>
                <?php if($unread_msgs > 0): ?><span class="nav-badge"><?php echo $unread_msgs; ?></span><?php endif; ?>
            </a>
        </nav>
        <div class="sidebar-footer">
            <a href="backend/logout.php"><span>🚪</span> Logout</a>
        </div>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
                <h1>Receiver Dashboard</h1>
                <p><?php echo htmlspecialchars($user_area); ?>, <?php echo htmlspecialchars($user_city); ?></p>
            </div>
            <div class="topbar-right">
                <button id="themeToggle" class="theme-toggle">🌙</button>
                <div class="topbar-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
            </div>
        </div>

        <div class="page-body">
            <div class="welcome-banner">
                <h2>👋 Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
                <p>Browse food donations available near you in <?php echo htmlspecialchars($user_city); ?>.</p>
            </div>

            <?php if(isset($_GET['success']) && $_GET['success'] == 'requested'): ?>
                <div class="alert alert-success">✅ Request sent successfully! Waiting for admin approval.</div>
            <?php endif; ?>
            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-warning">⚠️ <?php
                    if($_GET['error'] == 'already_requested') echo 'You have already requested this food item.';
                    elseif($_GET['error'] == 'food_expired')  echo 'Sorry, this food has already expired.';
                    else echo 'Something went wrong. Please try again.';
                ?></div>
            <?php endif; ?>

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-card-icon green">🍱</div>
                    <div class="stat-card-info"><div class="stat-label">Available Now</div><div class="stat-value"><?php echo $available_food; ?></div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon blue">📬</div>
                    <div class="stat-card-info"><div class="stat-label">Total Requests</div><div class="stat-value"><?php echo $total_requests; ?></div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon orange">⏳</div>
                    <div class="stat-card-info"><div class="stat-label">Pending</div><div class="stat-value"><?php echo $pending_requests; ?></div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon red">✅</div>
                    <div class="stat-card-info"><div class="stat-label">Approved</div><div class="stat-value"><?php echo $approved_requests; ?></div></div>
                </div>
            </div>

            <!-- Messages -->
            <div class="dashboard-card" id="messages">
                <div class="card-header"><div class="card-title">💬 Messages & Notifications</div></div>
                <?php if(mysqli_num_rows($all_msgs) > 0): ?>
                <div class="notification-panel">
                    <?php while($msg = mysqli_fetch_assoc($all_msgs)): ?>
                        <div class="notification-item">
                            <div class="notif-icon <?php echo ($msg['type']=='approval'||$msg['type']=='request_approved') ? 'success' : 'info'; ?>">
                                <?php
                                if($msg['type']=='approval') echo '✅';
                                elseif($msg['type']=='food_posted') echo '🍱';
                                elseif($msg['type']=='request_approved') echo '🎉';
                                else echo '📢';
                                ?>
                            </div>
                            <div class="notif-body">
                                <div class="notif-title"><?php echo htmlspecialchars($msg['title']); ?></div>
                                <div class="notif-text"><?php echo nl2br(htmlspecialchars($msg['body'])); ?></div>
                                <div class="notif-time">📅 <?php echo date('M d, Y h:i A', strtotime($msg['created_at'])); ?></div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                    <p style="text-align:center;color:#666;padding:20px;">No messages yet.</p>
                <?php endif; ?>
            </div>

            <!-- Available Food — each card has its OWN form, no JS/modal needed -->
            <div class="dashboard-card" id="available-food">
                <div class="card-header">
                    <div class="card-title">🍱 Available Food Donations in <?php echo htmlspecialchars($user_city); ?></div>
                </div>
                <?php if($available_food > 0): ?>
                    <div class="food-grid">
                        <?php while($food = mysqli_fetch_assoc($food_posts)):
                            $now  = time();
                            $exp  = strtotime($food['expiry_datetime']);
                            $diff = ($exp - $now) / 60;
                            $life = max(1, ($exp - strtotime($food['created_at'])) / 60);
                            $pct  = max(0, min(100, ($diff / $life) * 100));
                            if($diff < 60)      { $ec = 'urgent';  $el = '🔴 < 1 hr left'; }
                            elseif($diff < 180) { $ec = 'warning'; $el = '🟡 Expiring soon'; }
                            else                { $ec = 'fresh';   $el = '🟢 Fresh'; }
                        ?>
                        <div class="food-item">
                            <?php if($food['image']): ?>
                                <img src="uploads/<?php echo htmlspecialchars($food['image']); ?>" style="width:100%;height:180px;object-fit:cover;">
                            <?php else: ?>
                                <div style="height:180px;background:linear-gradient(135deg,#ffd89b,#f39c12);display:flex;align-items:center;justify-content:center;font-size:3rem;">🍱</div>
                            <?php endif; ?>
                            <div class="food-info">
                                <h4><?php echo htmlspecialchars($food['food_name']); ?></h4>
                                <p style="color:var(--text-light);font-size:13px;margin-bottom:8px;">
                                    by <?php echo htmlspecialchars($food['restaurant_name']); ?>
                                </p>
                                <span class="expiry-tag <?php echo $ec; ?>"><?php echo $el; ?></span>
                                <div class="expiry-bar">
                                    <div class="expiry-fill <?php echo $ec; ?>" style="width:<?php echo $pct; ?>%"></div>
                                </div>
                                <div class="food-meta">
                                    <span>📦 <?php echo htmlspecialchars($food['quantity']); ?></span>
                                    <span>⏰ <?php echo htmlspecialchars($food['expiry_time']); ?></span>
                                </div>
                                <div class="food-meta">
                                    <span>📍 <?php echo htmlspecialchars($food['area']); ?>, <?php echo htmlspecialchars($food['city']); ?></span>
                                </div>
                                <div class="food-meta">
                                    <span>🕐 Expires: <?php echo date('h:i A', strtotime($food['expiry_datetime'])); ?></span>
                                </div>
                                <div class="food-meta" style="font-size:12px;color:#aaa;">
                                    <span>🏠 <?php echo htmlspecialchars($food['restaurant_address']); ?></span>
                                </div>
                                <div class="food-meta" style="font-size:12px;color:#aaa;">
                                    <span>📞 <?php echo htmlspecialchars($food['restaurant_phone']); ?></span>
                                </div>

                                <!-- DIRECT FORM - no modal, no JS required -->
                                <form action="backend/request_food.php" method="POST" style="margin-top:10px;"
                                      onsubmit="return confirm('Request food from <?php echo addslashes(htmlspecialchars($food['restaurant_name'])); ?>?');">
                                    <input type="hidden" name="food_id" value="<?php echo (int)$food['id']; ?>">
                                    <button type="submit" class="request-form-btn">🙏 Request This Food</button>
                                </form>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align:center;padding:40px;color:#999;">
                        <div style="font-size:3rem;margin-bottom:15px;">🍽️</div>
                        <p>No food donations available in your area right now.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- My Requests -->
            <div class="dashboard-card" id="my-requests">
                <div class="card-header"><div class="card-title">📬 Your Requests</div></div>
                <?php if(mysqli_num_rows($requests) > 0): ?>
                    <div class="food-grid">
                        <?php while($req = mysqli_fetch_assoc($requests)): ?>
                        <div class="food-item">
                            <?php if($req['image']): ?>
                                <img src="uploads/<?php echo htmlspecialchars($req['image']); ?>" style="height:150px;object-fit:cover;width:100%;">
                            <?php else: ?>
                                <div style="height:150px;background:linear-gradient(135deg,#dfe6e9,#b2bec3);display:flex;align-items:center;justify-content:center;font-size:2.5rem;">🍱</div>
                            <?php endif; ?>
                            <div class="food-info">
                                <h4><?php echo htmlspecialchars($req['food_name']); ?></h4>
                                <p style="color:var(--text-light);font-size:13px;margin-bottom:8px;">from <?php echo htmlspecialchars($req['restaurant_name']); ?></p>
                                <div class="food-meta"><span>📦 <?php echo htmlspecialchars($req['quantity']); ?></span></div>
                                <span class="status-badge status-<?php echo $req['status']; ?>">
                                    <?php
                                    if($req['status']=='approved')     echo '✅ Approved';
                                    elseif($req['status']=='pending')  echo '⏳ Pending';
                                    else                               echo '❌ Rejected';
                                    ?>
                                </span>
                                <p style="margin-top:10px;font-size:12px;color:#999;">
                                    Requested: <?php echo date('M d, Y h:i A', strtotime($req['requested_at'])); ?>
                                </p>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align:center;padding:40px;color:#999;">
                        <div style="font-size:3rem;margin-bottom:15px;">📭</div>
                        <p>No requests yet. Browse available food above!</p>
                    </div>
                <?php endif; ?>
            </div>

        </div><!-- /page-body -->
    </div><!-- /main-content -->
</div><!-- /dashboard-layout -->

<script src="js/theme.js"></script>
<script>
function toggleSidebar() { document.getElementById('sidebar').classList.toggle('open'); }
</script>
</body>
</html>