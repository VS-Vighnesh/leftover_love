<?php
include 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

// Handle send message form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $to_user = (int)$_POST['to_user'];
    $title   = mysqli_real_escape_string($conn, $_POST['title']);
    $body    = mysqli_real_escape_string($conn, $_POST['body']);
    $type    = mysqli_real_escape_string($conn, $_POST['type']);

    if ($to_user && $title && $body) {
        // If sending to "all", loop through all users
        if ($to_user == -1) {
            $all = mysqli_query($conn, "SELECT id FROM users WHERE role != 'admin'");
            while ($row = mysqli_fetch_assoc($all)) {
                mysqli_query($conn, "INSERT INTO messages (user_id, type, title, body) VALUES ({$row['id']}, '$type', '$title', '$body')");
            }
        } else {
            mysqli_query($conn, "INSERT INTO messages (user_id, type, title, body) VALUES ($to_user, '$type', '$title', '$body')");
        }
        header("Location: admin_messages.php?success=1");
        exit();
    } else {
        $error = 'Please fill all fields.';
    }
}

if (isset($_GET['success'])) $success = 'Message sent successfully!';

// Pre-fill if coming from "Message" button on user table
$prefill_to   = isset($_GET['to'])   ? (int)$_GET['to']            : 0;
$prefill_name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : '';

// Get all users for dropdown
$all_users = mysqli_query($conn, "SELECT id, name, role, city FROM users WHERE role != 'admin' AND status = 'approved' ORDER BY role, name");

// Recent messages sent
$recent_msgs = mysqli_query($conn, "SELECT m.*, u.name as user_name, u.role FROM messages m JOIN users u ON m.user_id = u.id ORDER BY m.created_at DESC LIMIT 30");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Messages - Leftover_Love</title>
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
                <span class="sidebar-user-role">🛡️ Administrator</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="sidebar-section-label">Main</div>
            <a href="admin_dashboard.php">
                <span class="nav-icon">📊</span>
                <span class="nav-label">Dashboard</span>
            </a>
            <div class="sidebar-section-label">Management</div>
            <a href="admin_dashboard.php#pending-users">
                <span class="nav-icon">👥</span>
                <span class="nav-label">Pending Users</span>
            </a>
            <a href="admin_dashboard.php#food-requests">
                <span class="nav-icon">🍱</span>
                <span class="nav-label">Food Requests</span>
            </a>
            <a href="admin_dashboard.php#all-users">
                <span class="nav-icon">🏢</span>
                <span class="nav-label">All Users</span>
            </a>
            <div class="sidebar-section-label">Communication</div>
            <a href="admin_messages.php" class="active">
                <span class="nav-icon">💬</span>
                <span class="nav-label">Send Messages</span>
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
                <h1>Send Messages</h1>
                <p>Notify users about approvals and updates</p>
            </div>
            <div class="topbar-right">
                <button id="themeToggle" class="theme-toggle">🌙</button>
                <div class="topbar-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
            </div>
        </div>

        <div class="page-body">
            <div class="welcome-banner">
                <h2>💬 Admin Messaging Centre</h2>
                <p>Send approval notifications and announcements to restaurants and receivers.</p>
            </div>

            <?php if($success): ?>
                <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-error">❌ <?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Compose Message -->
            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-title">✉️ Compose New Message</div>
                </div>
                <form method="POST">
                    <div class="form-group">
                        <label>Send To</label>
                        <select name="to_user" required class="form-control" style="width:100%;padding:12px 15px;border:2px solid var(--border-color);border-radius:10px;font-size:15px;background:var(--white);color:var(--text-dark);">
                            <option value="">— Select recipient —</option>
                            <option value="-1" <?php echo $prefill_to == -1 ? 'selected' : ''; ?>>📢 All Users (Broadcast)</option>
                            <?php
                            $all_users_opt = mysqli_query($conn, "SELECT id, name, role, city FROM users WHERE role != 'admin' AND status = 'approved' ORDER BY role, name");
                            $current_role = '';
                            while ($u = mysqli_fetch_assoc($all_users_opt)):
                                if ($current_role != $u['role']) {
                                    $current_role = $u['role'];
                                    $label = $current_role == 'restaurant' ? '🏪 Restaurants' : '🏠 Receivers';
                                    echo "<optgroup label='$label'>";
                                }
                            ?>
                                <option value="<?php echo $u['id']; ?>" <?php echo $prefill_to == $u['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($u['name']); ?> (<?php echo $u['city']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Message Type</label>
                        <select name="type" style="width:100%;padding:12px 15px;border:2px solid var(--border-color);border-radius:10px;font-size:15px;background:var(--white);color:var(--text-dark);">
                            <option value="approval">✅ Account Approval</option>
                            <option value="food_posted">🍱 Food Posted</option>
                            <option value="request_approved">🎉 Request Approved</option>
                            <option value="general">📢 General Announcement</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Subject / Title</label>
                        <input type="text" name="title" placeholder="e.g. Your account has been approved!" required
                               value="<?php echo $prefill_name ? "Welcome to Leftover_Love, $prefill_name!" : ''; ?>"
                               style="width:100%;padding:12px 15px;border:2px solid var(--border-color);border-radius:10px;font-size:15px;background:var(--white);color:var(--text-dark);">
                    </div>

                    <div class="form-group">
                        <label>Message Body</label>
                        <textarea name="body" rows="5" placeholder="Write your message here..." required
                                  style="width:100%;padding:12px 15px;border:2px solid var(--border-color);border-radius:10px;font-size:15px;background:var(--white);color:var(--text-dark);resize:vertical;"><?php
                            if ($prefill_name) echo "Dear $prefill_name,\n\nWe are pleased to inform you that your registration on Leftover_Love has been approved. You can now log in and start using the platform.\n\nThank you for joining our mission to reduce food waste!\n\n— Team Leftover_Love";
                        ?></textarea>
                    </div>

                    <!-- Quick Templates -->
                    <div style="margin-bottom:20px;">
                        <p style="font-size:13px;color:var(--text-light);margin-bottom:10px;font-weight:600;">⚡ Quick Templates:</p>
                        <div style="display:flex;gap:10px;flex-wrap:wrap;">
                            <button type="button" class="btn-primary" style="padding:8px 16px;font-size:13px;" 
                                    onclick="fillTemplate('approval')">✅ Approval Notice</button>
                            <button type="button" class="btn-primary" style="padding:8px 16px;font-size:13px;background:linear-gradient(135deg,#00b894,#00cec9);" 
                                    onclick="fillTemplate('welcome')">👋 Welcome Message</button>
                            <button type="button" class="btn-primary" style="padding:8px 16px;font-size:13px;background:linear-gradient(135deg,#6c5ce7,#a29bfe);" 
                                    onclick="fillTemplate('reminder')">⏰ Reminder</button>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit" style="max-width:200px;">📤 Send Message</button>
                </form>
            </div>

            <!-- Message History -->
            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-title">📬 Message History (Recent 30)</div>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Recipient</th>
                                <th>Role</th>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Sent At</th>
                                <th>Read?</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($recent_msgs) > 0): ?>
                                <?php while($m = mysqli_fetch_assoc($recent_msgs)): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($m['user_name']); ?></strong></td>
                                        <td><?php echo $m['role']=='restaurant'?'🏪':'🏠'; ?></td>
                                        <td><?php echo htmlspecialchars($m['title']); ?></td>
                                        <td><span class="status-badge status-approved" style="font-size:11px;"><?php echo $m['type']; ?></span></td>
                                        <td><?php echo date('M d, Y H:i', strtotime($m['created_at'])); ?></td>
                                        <td><?php echo $m['is_read'] ? '✅ Read' : '📬 Unread'; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align:center;padding:30px;color:#666;">No messages sent yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/theme.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}

function fillTemplate(type) {
    const titleEl = document.querySelector('input[name="title"]');
    const bodyEl  = document.querySelector('textarea[name="body"]');
    const typeEl  = document.querySelector('select[name="type"]');

    if (type === 'approval') {
        titleEl.value = 'Your account has been approved! ✅';
        bodyEl.value  = 'Dear User,\n\nGreat news! Your registration on Leftover_Love has been approved by our admin team.\n\nYou can now log in to your account and start using all platform features.\n\nThank you for joining our food sharing mission!\n\n— Team Leftover_Love';
        typeEl.value  = 'approval';
    } else if (type === 'welcome') {
        titleEl.value = 'Welcome to Leftover_Love! 🍜';
        bodyEl.value  = 'Dear User,\n\nWelcome to Leftover_Love — the platform connecting restaurants with orphanages and old age homes!\n\nWe\'re excited to have you as part of our community. Every meal shared makes a real difference.\n\nGet started today and help us reduce food waste.\n\n— Team Leftover_Love';
        typeEl.value  = 'general';
    } else if (type === 'reminder') {
        titleEl.value = 'Reminder: Keep your food listings updated ⏰';
        bodyEl.value  = 'Dear Partner,\n\nThis is a friendly reminder to keep your food listings up to date on Leftover_Love.\n\nPlease ensure that expired listings are removed and fresh donations are posted regularly to help those in need.\n\nThank you for your continued support!\n\n— Team Leftover_Love';
        typeEl.value  = 'general';
    }
}
</script>
</body>
</html>