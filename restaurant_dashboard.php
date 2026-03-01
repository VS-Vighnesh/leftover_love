<?php
include 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'restaurant') {
    header("Location: login.php");
    exit();
}

// Auto-expire food posts
mysqli_query($conn, "UPDATE food_posts SET is_expired = 1 WHERE expiry_datetime < NOW() AND is_expired = 0");

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM food_posts WHERE restaurant_id = $user_id ORDER BY created_at DESC";
$food_posts = mysqli_query($conn, $sql);

// Stats
$total_posts    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM food_posts WHERE restaurant_id = $user_id"))['c'];
$active_posts   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM food_posts WHERE restaurant_id = $user_id AND is_expired = 0"))['c'];
$expired_posts  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM food_posts WHERE restaurant_id = $user_id AND is_expired = 1"))['c'];
$total_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM requests r JOIN food_posts fp ON r.food_id = fp.id WHERE fp.restaurant_id = $user_id"))['c'];

// Unread messages
$unread_msgs_res = mysqli_query($conn, "SELECT COUNT(*) as c FROM messages WHERE user_id = $user_id AND is_read = 0");
$unread_msgs = mysqli_fetch_assoc($unread_msgs_res)['c'];

// Recent messages
$msgs = mysqli_query($conn, "SELECT * FROM messages WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5");
mysqli_query($conn, "UPDATE messages SET is_read = 1 WHERE user_id = $user_id AND is_read = 0");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Dashboard - Leftover_Love</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <a href="index.html" class="sidebar-brand">
            <span class="logo-icon">🍜</span>
            <span class="logo-text">Leftover_<span class="highlight">Love</span></span>
        </a>

        <div class="sidebar-user">
            <div class="sidebar-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
            <div class="sidebar-user-info">
                <span class="sidebar-user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <span class="sidebar-user-role">🏪 Restaurant</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section-label">Main</div>
            <a href="restaurant_dashboard.php" class="active">
                <span class="nav-icon">📊</span>
                <span class="nav-label">Dashboard</span>
            </a>

            <div class="sidebar-section-label">Food Management</div>
            <a href="restaurant_dashboard.php#upload" onclick="openModal(); return false;">
                <span class="nav-icon">➕</span>
                <span class="nav-label">Add Food Post</span>
            </a>
            <a href="restaurant_dashboard.php#my-posts">
                <span class="nav-icon">🍱</span>
                <span class="nav-label">My Food Posts</span>
                <?php if($active_posts > 0): ?>
                    <span class="nav-badge"><?php echo $active_posts; ?></span>
                <?php endif; ?>
            </a>
            <a href="restaurant_dashboard.php#requests">
                <span class="nav-icon">📬</span>
                <span class="nav-label">Requests Received</span>
            </a>

            <div class="sidebar-section-label">Account</div>
            <a href="restaurant_dashboard.php#messages">
                <span class="nav-icon">💬</span>
                <span class="nav-label">Messages</span>
                <?php if($unread_msgs > 0): ?>
                    <span class="nav-badge"><?php echo $unread_msgs; ?></span>
                <?php endif; ?>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="backend/logout.php"><span>🚪</span> Logout</a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
                <h1>Restaurant Dashboard</h1>
                <p>Manage your food donations</p>
            </div>
            <div class="topbar-right">
                <button id="themeToggle" class="theme-toggle">🌙</button>
                <div class="topbar-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
            </div>
        </div>

        <div class="page-body">
            <div class="welcome-banner">
                <h2>👋 Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
                <p>Help reduce food waste — share your surplus food with those who need it.</p>
            </div>

            <?php if($unread_msgs > 0): ?>
                <div class="alert alert-info">
                    📬 You have <strong><?php echo $unread_msgs; ?></strong> new message(s) from the admin. <a href="#messages" style="color:var(--primary-color);font-weight:600;">View below ↓</a>
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">✅ Food uploaded successfully! It will auto-expire at the scheduled time.</div>
            <?php endif; ?>

            <?php if(isset($_GET['error']) && $_GET['error'] == 'upload_failed'): ?>
                <div class="alert alert-error">❌ Upload failed! Please try again.</div>
            <?php endif; ?>

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-card-icon orange">📋</div>
                    <div class="stat-card-info">
                        <div class="stat-label">Total Posts</div>
                        <div class="stat-value"><?php echo $total_posts; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon green">✅</div>
                    <div class="stat-card-info">
                        <div class="stat-label">Active Posts</div>
                        <div class="stat-value"><?php echo $active_posts; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon red">⏰</div>
                    <div class="stat-card-info">
                        <div class="stat-label">Expired Posts</div>
                        <div class="stat-value"><?php echo $expired_posts; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon blue">📬</div>
                    <div class="stat-card-info">
                        <div class="stat-label">Requests Received</div>
                        <div class="stat-value"><?php echo $total_requests; ?></div>
                    </div>
                </div>
            </div>

            <!-- Messages from Admin -->
            <div class="dashboard-card" id="messages">
                <div class="card-header">
                    <div class="card-title">💬 Messages from Admin</div>
                </div>
                <?php
                $all_msgs = mysqli_query($conn, "SELECT * FROM messages WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 10");
                if (mysqli_num_rows($all_msgs) > 0):
                ?>
                <div class="notification-panel">
                    <?php while($msg = mysqli_fetch_assoc($all_msgs)): ?>
                        <div class="notification-item">
                            <div class="notif-icon <?php echo $msg['type']=='approval'?'success':($msg['type']=='general'?'info':'warning'); ?>">
                                <?php
                                echo $msg['type']=='approval'?'✅':($msg['type']=='food_posted'?'🍱':($msg['type']=='request_approved'?'🎉':'📢'));
                                ?>
                            </div>
                            <div class="notif-body">
                                <div class="notif-title"><?php echo htmlspecialchars($msg['title']); ?></div>
                                <div class="notif-text"><?php echo nl2br(htmlspecialchars($msg['body'])); ?></div>
                                <div class="notif-time">📅 <?php echo date('M d, Y H:i', strtotime($msg['created_at'])); ?></div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                    <p style="text-align:center;color:#666;padding:20px;">No messages yet.</p>
                <?php endif; ?>
            </div>

            <!-- Upload Food Button -->
            <div class="dashboard-card" id="upload">
                <div class="card-header">
                    <div class="card-title">➕ Share Food Donation</div>
                </div>
                <p style="color:var(--text-light);margin-bottom:15px;">Post your surplus food so nearby orphanages and old age homes can request it.</p>
                <button class="btn-primary" onclick="openModal()">🍱 Add New Food Post</button>
            </div>

            <!-- My Food Posts -->
            <div class="dashboard-card" id="my-posts">
                <div class="card-header">
                    <div class="card-title">🍱 My Food Posts</div>
                </div>
                <?php if(mysqli_num_rows($food_posts) > 0): ?>
                    <div class="food-grid">
                        <?php while($food = mysqli_fetch_assoc($food_posts)): ?>
                            <?php
                            $now = time();
                            $exp = strtotime($food['expiry_datetime']);
                            $diff_mins = ($exp - $now) / 60;
                            $total_life = ($exp - strtotime($food['created_at'])) / 60;
                            $remaining_pct = $total_life > 0 ? max(0, min(100, ($diff_mins / $total_life) * 100)) : 0;

                            if ($food['is_expired'] || $diff_mins < 0) {
                                $expiry_class = 'expired'; $expiry_label = '⚫ Expired';
                            } elseif ($diff_mins < 60) {
                                $expiry_class = 'urgent'; $expiry_label = '🔴 < 1 hr left';
                            } elseif ($diff_mins < 180) {
                                $expiry_class = 'warning'; $expiry_label = '🟡 Expiring soon';
                            } else {
                                $expiry_class = 'fresh'; $expiry_label = '🟢 Fresh';
                            }
                            ?>
                            <div class="food-item" style="<?php echo $food['is_expired'] ? 'opacity:0.6;' : ''; ?>">
                                <?php if($food['image']): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($food['image']); ?>" alt="<?php echo htmlspecialchars($food['food_name']); ?>">
                                <?php else: ?>
                                    <div style="height:160px;background:linear-gradient(135deg,#ffd89b,#f39c12);display:flex;align-items:center;justify-content:center;font-size:3rem;">🍱</div>
                                <?php endif; ?>
                                <div class="food-info">
                                    <h4><?php echo htmlspecialchars($food['food_name']); ?></h4>
                                    <span class="expiry-tag <?php echo $expiry_class; ?>"><?php echo $expiry_label; ?></span>
                                    <div class="expiry-bar">
                                        <div class="expiry-fill <?php echo $expiry_class; ?>" style="width:<?php echo $remaining_pct; ?>%"></div>
                                    </div>
                                    <div class="food-meta">
                                        <span>📦 <?php echo htmlspecialchars($food['quantity']); ?></span>
                                        <span>📍 <?php echo htmlspecialchars($food['area']); ?></span>
                                    </div>
                                    <div class="food-meta">
                                        <span>⏰ Expires: <?php echo date('M d, h:i A', strtotime($food['expiry_datetime'])); ?></span>
                                    </div>
                                    <p style="margin-top:8px;font-size:12px;color:#999;">
                                        Posted: <?php echo date('M d, Y', strtotime($food['created_at'])); ?>
                                    </p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align:center;padding:40px;color:#999;">
                        <div style="font-size:3rem;margin-bottom:15px;">🍱</div>
                        <p>No food posts yet. Start by adding your first donation!</p>
                        <button class="btn-primary" onclick="openModal()" style="margin-top:15px;">➕ Add Food Post</button>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Requests Received -->
            <div class="dashboard-card" id="requests">
                <div class="card-header">
                    <div class="card-title">📬 Requests for Your Food</div>
                </div>
                <?php
                $my_requests = mysqli_query($conn, "SELECT r.*, fp.food_name, u.name as receiver_name, u.city as receiver_city, u.phone as receiver_phone 
                    FROM requests r 
                    JOIN food_posts fp ON r.food_id = fp.id 
                    JOIN users u ON r.receiver_id = u.id 
                    WHERE fp.restaurant_id = $user_id 
                    ORDER BY r.requested_at DESC");
                ?>
                <?php if(mysqli_num_rows($my_requests) > 0): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Food Item</th>
                                <th>Requested By</th>
                                <th>City</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($req = mysqli_fetch_assoc($my_requests)): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($req['food_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($req['receiver_name']); ?></td>
                                    <td><?php echo htmlspecialchars($req['receiver_city']); ?></td>
                                    <td><?php echo htmlspecialchars($req['receiver_phone']); ?></td>
                                    <td><span class="status-badge status-<?php echo $req['status']; ?>"><?php echo ucfirst($req['status']); ?></span></td>
                                    <td><?php echo date('M d, Y', strtotime($req['requested_at'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <p style="text-align:center;color:#666;padding:30px;">No requests yet for your food posts.</p>
                <?php endif; ?>
            </div>

        </div><!-- /page-body -->
    </div><!-- /main-content -->
</div><!-- /dashboard-layout -->

<!-- Upload Modal -->
<div id="uploadModal" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <h2 style="margin-bottom:5px;">🍱 Upload Food Donation</h2>
        <p style="color:var(--text-light);margin-bottom:25px;font-size:14px;">Fill in the details. The post will auto-expire when the time is reached.</p>
        <form action="backend/upload_food.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Food Name</label>
                <input type="text" name="food_name" placeholder="e.g., Vegetable Biryani" required>
            </div>
            <div class="form-group">
                <label>Quantity</label>
                <input type="text" name="quantity" placeholder="e.g., 50 servings" required>
            </div>
            <div class="form-group">
                <label>Freshness / Expiry Duration</label>
                <select name="expiry_hours" required style="width:100%;padding:12px 15px;border:2px solid var(--border-color);border-radius:10px;font-size:15px;background:var(--white);color:var(--text-dark);">
                    <option value="">— Select how long it stays fresh —</option>
                    <option value="1">1 Hour</option>
                    <option value="2">2 Hours</option>
                    <option value="3">3 Hours</option>
                    <option value="4">4 Hours</option>
                    <option value="6">6 Hours</option>
                    <option value="8">8 Hours</option>
                    <option value="12">12 Hours</option>
                    <option value="24">24 Hours (1 Day)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Food Image</label>
                <input type="file" name="image" accept="image/*" required>
            </div>
            <button type="submit" class="btn-submit">📤 Upload Food Post</button>
        </form>
    </div>
</div>

<script src="js/theme.js"></script>
<script>
function toggleSidebar() { document.getElementById('sidebar').classList.toggle('open'); }
function openModal()  { document.getElementById('uploadModal').classList.add('active'); }
function closeModal() { document.getElementById('uploadModal').classList.remove('active'); }
window.onclick = function(e) {
    if (e.target == document.getElementById('uploadModal')) closeModal();
};
</script>
</body>
</html>