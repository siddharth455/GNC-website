<?php
/**
 * Change Username & Password — Certificate Admin
 */
session_start();
if (!isset($_SESSION['cert_admin_logged_in']) || $_SESSION['cert_admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../db-config.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = getDBConnection();
    if (!$pdo) {
        $message = 'Database connection failed.';
        $messageType = 'error';
    } else {
        $currentPassword = $_POST['current_password'] ?? '';
        $newUsername      = trim($_POST['new_username'] ?? '');
        $newPassword      = $_POST['new_password'] ?? '';
        $confirmPassword  = $_POST['confirm_password'] ?? '';

        // Fetch current admin
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM certificate_admins WHERE id = ?");
        $stmt->execute([$_SESSION['cert_admin_id']]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($currentPassword, $admin['password_hash'])) {
            $message = 'Current password is incorrect.';
            $messageType = 'error';
        } elseif (empty($newUsername)) {
            $message = 'New username cannot be empty.';
            $messageType = 'error';
        } elseif (!empty($newPassword) && strlen($newPassword) < 6) {
            $message = 'New password must be at least 6 characters.';
            $messageType = 'error';
        } elseif (!empty($newPassword) && $newPassword !== $confirmPassword) {
            $message = 'New passwords do not match.';
            $messageType = 'error';
        } else {
            // Check if new username already taken by another admin
            $checkStmt = $pdo->prepare("SELECT id FROM certificate_admins WHERE username = ? AND id != ?");
            $checkStmt->execute([$newUsername, $admin['id']]);
            if ($checkStmt->fetch()) {
                $message = 'That username is already taken.';
                $messageType = 'error';
            } else {
                // Build update query
                if (!empty($newPassword)) {
                    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                    $upd = $pdo->prepare("UPDATE certificate_admins SET username = ?, password_hash = ? WHERE id = ?");
                    $upd->execute([$newUsername, $hash, $admin['id']]);
                    $message = 'Username and password updated successfully. Please log in again.';
                } else {
                    $upd = $pdo->prepare("UPDATE certificate_admins SET username = ? WHERE id = ?");
                    $upd->execute([$newUsername, $admin['id']]);
                    $message = 'Username updated successfully.';
                }
                $messageType = 'success';

                // If password changed, force re-login
                if (!empty($newPassword)) {
                    session_destroy();
                    // Show success then redirect
                }
            }
        }
    }
}

// Get current username
$currentUsername = '';
if (isset($_SESSION['cert_admin_id'])) {
    $pdo = getDBConnection();
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT username FROM certificate_admins WHERE id = ?");
        $stmt->execute([$_SESSION['cert_admin_id']]);
        $row = $stmt->fetch();
        $currentUsername = $row['username'] ?? '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Credentials — GNC Certificate Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
        }
        .header {
            background: linear-gradient(135deg, #1e3a5f 0%, #0f2744 100%);
            color: #fff;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 { font-size: 1.4rem; }
        .header a { color: #93c5fd; text-decoration: none; }
        .header a:hover { color: #fff; }
        .container {
            max-width: 500px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .card h2 {
            font-size: 1.3rem;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .card p.subtitle {
            font-size: 0.88rem;
            color: #64748b;
            margin-bottom: 28px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .form-group input {
            width: 100%;
            padding: 12px 14px;
            font-size: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            outline: none;
            font-family: inherit;
            transition: all 0.3s;
        }
        .form-group input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }
        .form-group small {
            display: block;
            margin-top: 4px;
            font-size: 12px;
            color: #94a3b8;
        }
        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 24px 0;
        }
        .btn-save {
            width: 100%;
            padding: 14px;
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-family: inherit;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(37,99,235,0.3);
        }
        .btn-save:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-1px);
        }
        .msg {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .msg.success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        .msg.error { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        @media (max-width: 600px) {
            .header { flex-direction: column; gap: 10px; text-align: center; }
            .card { padding: 24px 20px; }
        }
    </style>
</head>
<body>

<div class="header">
    <h1>🔐 Change Credentials</h1>
    <div>
        <a href="manage-certificates.php">&larr; Back to Dashboard</a>
        &nbsp;|&nbsp;
        <a href="manage-certificates.php?logout=1">Logout</a>
    </div>
</div>

<div class="container">
    <?php if ($message): ?>
        <div class="msg <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
        <?php if ($messageType === 'success' && strpos($message, 'log in again') !== false): ?>
            <script>setTimeout(function(){ window.location.href = 'login.php'; }, 2000);</script>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['cert_admin_logged_in'])): ?>
    <div class="card">
        <h2>Update Your Login</h2>
        <p class="subtitle">Change your username, password, or both. Current password is required to confirm.</p>

        <form method="POST" action="">
            <div class="form-group">
                <label>Current Password *</label>
                <input type="password" name="current_password" required placeholder="Enter your current password">
            </div>

            <hr class="divider">

            <div class="form-group">
                <label>New Username</label>
                <input type="text" name="new_username" required value="<?= htmlspecialchars($currentUsername) ?>">
                <small>Change this to update your login username</small>
            </div>

            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="new_password" placeholder="Leave blank to keep current password">
                <small>Minimum 6 characters. Leave blank if you only want to change username.</small>
            </div>

            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" placeholder="Re-enter new password">
            </div>

            <button type="submit" class="btn-save">Save Changes</button>
        </form>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
