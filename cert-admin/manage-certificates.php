<?php
session_start();
if (!isset($_SESSION['cert_admin_logged_in']) || $_SESSION['cert_admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../db-config.php';
$pdo = getDBConnection();

$message = '';
$messageType = '';
$editData = null;

// Handle image upload — returns [binary, mime] or [null, null]
function processImageUpload($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) return [null, null];
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, $allowed)) return [null, null];
    if ($file['size'] > 2 * 1024 * 1024) return [null, null]; // 2MB max
    $imageData = file_get_contents($file['tmp_name']);
    return [$imageData, $mime];
}

// Handle add/update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add' || $_POST['action'] === 'update') {
        $certNum        = strtoupper(trim($_POST['certificate_number'] ?? ''));
        $name           = trim($_POST['student_name'] ?? '');
        $program        = trim($_POST['program'] ?? '');
        $specialization = trim($_POST['specialization'] ?? '');
        $issueDate      = trim($_POST['issue_date'] ?? '');
        $status         = ($_POST['status'] ?? 'valid') === 'revoked' ? 'revoked' : 'valid';

        if ($certNum && $name && $program && $issueDate) {
            try {
                if ($_POST['action'] === 'add') {
                    // Process image if uploaded
                    list($imageData, $imageMime) = [null, null];
                    if (isset($_FILES['student_image']) && $_FILES['student_image']['error'] === UPLOAD_ERR_OK) {
                        list($imageData, $imageMime) = processImageUpload($_FILES['student_image']);
                    }

                    $stmt = $pdo->prepare("INSERT INTO dhm_certificates (certificate_number, student_name, program, specialization, issue_date, student_image, image_mime_type, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$certNum, $name, $program, $specialization, $issueDate, $imageData, $imageMime, $status]);
                    $message = "Certificate <strong>$certNum</strong> added successfully.";
                    $messageType = 'success';
                } else {
                    $id = (int)$_POST['id'];

                    // Process image if uploaded
                    list($imageData, $imageMime) = [null, null];
                    $hasNewImage = isset($_FILES['student_image']) && $_FILES['student_image']['error'] === UPLOAD_ERR_OK;
                    if ($hasNewImage) {
                        list($imageData, $imageMime) = processImageUpload($_FILES['student_image']);
                    }

                    if ($hasNewImage && $imageData !== null) {
                        $stmt = $pdo->prepare("UPDATE dhm_certificates SET certificate_number=?, student_name=?, program=?, specialization=?, issue_date=?, student_image=?, image_mime_type=?, status=? WHERE id=?");
                        $stmt->execute([$certNum, $name, $program, $specialization, $issueDate, $imageData, $imageMime, $status, $id]);
                    } else {
                        $stmt = $pdo->prepare("UPDATE dhm_certificates SET certificate_number=?, student_name=?, program=?, specialization=?, issue_date=?, status=? WHERE id=?");
                        $stmt->execute([$certNum, $name, $program, $specialization, $issueDate, $status, $id]);
                    }
                    $message = "Certificate <strong>$certNum</strong> updated.";
                    $messageType = 'success';
                }
            } catch (PDOException $e) {
                $message = "Error: " . (strpos($e->getMessage(), 'Duplicate') !== false ? 'Certificate number already exists.' : $e->getMessage());
                $messageType = 'error';
            }
        } else {
            $message = 'All fields are required (except specialization).';
            $messageType = 'error';
        }
    }

    // Delete
    if ($_POST['action'] === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM dhm_certificates WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'Certificate deleted.';
        $messageType = 'success';
    }

    // CSV Import
    if ($_POST['action'] === 'csv_import' && isset($_FILES['csv_file'])) {
        $file = $_FILES['csv_file'];
        if ($file['error'] === UPLOAD_ERR_OK && pathinfo($file['name'], PATHINFO_EXTENSION) === 'csv') {
            $handle = fopen($file['tmp_name'], 'r');
            $header = fgetcsv($handle);
            // Support both old and new CSV formats
            $expectedOld = ['certificate_number','student_name','program','issue_date','status'];
            $expectedNew = ['certificate_number','student_name','program','specialization','issue_date','status'];
            $hasSpecialization = ($header === $expectedNew);
            $validHeader = ($header === $expectedOld || $header === $expectedNew);

            if ($validHeader) {
                $imported = 0; $skipped = 0;
                if ($hasSpecialization) {
                    $stmt = $pdo->prepare("INSERT INTO dhm_certificates (certificate_number, student_name, program, specialization, issue_date, status) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE student_name=VALUES(student_name), program=VALUES(program), specialization=VALUES(specialization), issue_date=VALUES(issue_date), status=VALUES(status)");
                } else {
                    $stmt = $pdo->prepare("INSERT INTO dhm_certificates (certificate_number, student_name, program, issue_date, status) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE student_name=VALUES(student_name), program=VALUES(program), issue_date=VALUES(issue_date), status=VALUES(status)");
                }
                while (($row = fgetcsv($handle)) !== false) {
                    $minCols = $hasSpecialization ? 6 : 5;
                    if (count($row) >= $minCols) {
                        try {
                            if ($hasSpecialization) {
                                $stmt->execute([strtoupper(trim($row[0])), trim($row[1]), trim($row[2]), trim($row[3]), trim($row[4]), trim($row[5])]);
                            } else {
                                $stmt->execute([strtoupper(trim($row[0])), trim($row[1]), trim($row[2]), trim($row[3]), trim($row[4])]);
                            }
                            $imported++;
                        } catch (PDOException $e) { $skipped++; }
                    } else { $skipped++; }
                }
                fclose($handle);
                $message = "Imported: <strong>$imported</strong>" . ($skipped ? ", Skipped: <strong>$skipped</strong>" : '');
                $messageType = 'success';
            } else {
                fclose($handle);
                $message = 'CSV header mismatch. Expected: ' . implode(', ', $expectedNew) . ' (or without specialization)';
                $messageType = 'error';
            }
        } else {
            $message = 'Please upload a valid .csv file.';
            $messageType = 'error';
        }
    }
}

// Edit mode
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT id, certificate_number, student_name, program, specialization, issue_date, image_mime_type, status FROM dhm_certificates WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editData = $stmt->fetch();
}

// Search & list
$search = trim($_GET['search'] ?? '');
if ($search) {
    $stmt = $pdo->prepare("SELECT id, certificate_number, student_name, program, specialization, issue_date, student_image, image_mime_type, status FROM dhm_certificates WHERE certificate_number LIKE ? OR student_name LIKE ? ORDER BY id DESC");
    $like = "%$search%";
    $stmt->execute([$like, $like]);
} else {
    $stmt = $pdo->query("SELECT id, certificate_number, student_name, program, specialization, issue_date, student_image, image_mime_type, status FROM dhm_certificates ORDER BY id DESC");
}
$certificates = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Certificate Management — GNC Admin</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; background: #f1f5f9; color: #1e293b; }
    .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
    .header { background: linear-gradient(135deg, #1e3a5f 0%, #0f2744 100%); color: #fff; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; }
    .header h1 { font-size: 1.4rem; }
    .header a { color: #93c5fd; text-decoration: none; }
    .header .nav-links { display: flex; align-items: center; gap: 8px; }
    .header .nav-links a { padding: 6px 12px; border-radius: 6px; transition: background 0.2s; }
    .header .nav-links a:hover { background: rgba(255,255,255,0.1); }
    .header .logout-btn { background: rgba(239,68,68,0.2); color: #fca5a5; border: 1px solid rgba(239,68,68,0.3); }
    .header .logout-btn:hover { background: rgba(239,68,68,0.4); color: #fff; }
    .card { background: #fff; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 25px; margin-bottom: 20px; }
    .card h2 { font-size: 1.2rem; margin-bottom: 15px; color: #1e293b; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }

    /* Messages */
    .msg { padding: 12px 18px; border-radius: 8px; margin-bottom: 15px; font-size: 0.95rem; }
    .msg-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .msg-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

    /* Form */
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
    .form-group { display: flex; flex-direction: column; }
    .form-group.full-width { grid-column: 1 / -1; }
    .form-group label { font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px; }
    .form-group input, .form-group select { padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; transition: border-color 0.2s; }
    .form-group input:focus, .form-group select:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
    .form-actions { grid-column: 1 / -1; display: flex; gap: 10px; margin-top: 5px; }
    .btn { padding: 10px 24px; border: none; border-radius: 8px; font-size: 0.95rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
    .btn-primary { background: #3b82f6; color: #fff; }
    .btn-primary:hover { background: #2563eb; }
    .btn-secondary { background: #e2e8f0; color: #475569; }
    .btn-edit { background: #f59e0b; color: #fff; padding: 5px 14px; border-radius: 6px; font-size: 0.8rem; border: none; cursor: pointer; }
    .btn-delete { background: #ef4444; color: #fff; padding: 5px 14px; border-radius: 6px; font-size: 0.8rem; border: none; cursor: pointer; }

    /* Image preview */
    .current-photo { display: flex; align-items: center; gap: 10px; margin-top: 5px; }
    .current-photo img { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0; }

    /* CSV section */
    .csv-row { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; }
    .csv-row input[type="file"] { flex: 1; }
    .csv-hint { font-size: 0.82rem; color: #64748b; margin-top: 8px; }

    /* Search */
    .search-row { display: flex; gap: 10px; margin-bottom: 15px; }
    .search-row input { flex: 1; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; }

    /* Table */
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f8fafc; text-align: left; padding: 12px 14px; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; border-bottom: 2px solid #e2e8f0; }
    td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; vertical-align: middle; }
    tr:hover { background: #f8fafc; }
    .status-valid { color: #16a34a; font-weight: 600; }
    .status-revoked { color: #dc2626; font-weight: 600; }
    .thumb-img { width: 40px; height: 40px; object-fit: cover; border-radius: 50%; border: 2px solid #e2e8f0; }
    .thumb-placeholder { width: 40px; height: 40px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 1.1rem; border: 2px solid #e2e8f0; }
    .actions { display: flex; gap: 6px; }

    .admin-welcome { font-size: 0.9rem; color: #93c5fd; margin-right: 10px; }

    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
        .header { flex-direction: column; gap: 10px; text-align: center; }
    }
</style>
</head>
<body>

<div class="header">
    <h1>📋 Certificate Management</h1>
    <div class="nav-links">
        <span class="admin-welcome">Welcome, <?= htmlspecialchars($_SESSION['cert_admin_name'] ?? 'Admin') ?></span>
        <a href="../best-dhm-colleges-in-dehradun#verify-certificate" target="_blank">View Verification Page</a>
        <a href="change-password.php">Change Credentials</a>
        <a href="?logout=1" class="logout-btn">🚪 Logout</a>
    </div>
</div>

<div class="container">

    <?php if ($message): ?>
        <div class="msg msg-<?= $messageType ?>"><?= $message ?></div>
    <?php endif; ?>

    <!-- Add / Edit Form -->
    <div class="card">
        <h2><?= $editData ? '✏️ Edit Certificate' : '➕ Add New Certificate' ?></h2>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?= $editData ? 'update' : 'add' ?>">
            <?php if ($editData): ?><input type="hidden" name="id" value="<?= $editData['id'] ?>"><?php endif; ?>

            <div class="form-grid">
                <div class="form-group">
                    <label>Certificate Number</label>
                    <input type="text" name="certificate_number" placeholder="CERT-2026-251" value="<?= $editData ? htmlspecialchars($editData['certificate_number']) : '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Student Name</label>
                    <input type="text" name="student_name" placeholder="Full Name" value="<?= $editData ? htmlspecialchars($editData['student_name']) : '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Program</label>
                    <input type="text" name="program" value="<?= $editData ? htmlspecialchars($editData['program']) : 'Diploma in Hotel Management' ?>" required>
                </div>
                <div class="form-group">
                    <label>Specialization</label>
                    <input type="text" name="specialization" placeholder="e.g. Food Production, Front Office, Housekeeping" value="<?= $editData ? htmlspecialchars($editData['specialization'] ?? '') : '' ?>">
                </div>
                <div class="form-group">
                    <label>Issue Date</label>
                    <input type="date" name="issue_date" value="<?= $editData ? htmlspecialchars($editData['issue_date']) : '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Student Photo (JPG/PNG/WebP, max 2MB)</label>
                    <input type="file" name="student_image" accept="image/jpeg,image/png,image/webp">
                    <?php if ($editData && !empty($editData['image_mime_type'])): ?>
                        <div class="current-photo">
                            <small style="color:#64748b">Current photo uploaded ✓ — upload new to replace</small>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="valid" <?= ($editData && $editData['status'] === 'valid') ? 'selected' : '' ?>>Valid</option>
                        <option value="revoked" <?= ($editData && $editData['status'] === 'revoked') ? 'selected' : '' ?>>Revoked</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?= $editData ? 'Update Certificate' : 'Add Certificate' ?></button>
                    <?php if ($editData): ?><a href="manage-certificates" class="btn btn-secondary">Cancel</a><?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <!-- CSV Import -->
    <div class="card">
        <h2>📁 Bulk Import (CSV)</h2>
        <p class="csv-hint">CSV columns: <code>certificate_number, student_name, program, specialization, issue_date, status</code></p>
        <form method="post" enctype="multipart/form-data" style="margin-top: 12px;">
            <input type="hidden" name="action" value="csv_import">
            <div class="csv-row">
                <input type="file" name="csv_file" accept=".csv" required>
                <button type="submit" class="btn btn-primary">Import CSV</button>
            </div>
            <p class="csv-hint">Note: Student photos must be uploaded individually per certificate. Old CSV format (without specialization) is also supported.</p>
        </form>
    </div>

    <!-- Certificate List -->
    <div class="card">
        <h2>📋 All Certificates (<?= count($certificates) ?>)</h2>

        <form method="get" class="search-row">
            <input type="text" name="search" placeholder="Search by certificate number or name..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if ($search): ?><a href="manage-certificates" class="btn btn-secondary">Clear</a><?php endif; ?>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Certificate No.</th>
                        <th>Student Name</th>
                        <th>Program</th>
                        <th>Specialization</th>
                        <th>Issue Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($certificates)): ?>
                        <tr><td colspan="8" style="text-align:center;color:#94a3b8;padding:30px;">No certificates found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($certificates as $cert): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($cert['student_image']) && !empty($cert['image_mime_type'])): ?>
                                        <img src="data:<?= htmlspecialchars($cert['image_mime_type']) ?>;base64,<?= base64_encode($cert['student_image']) ?>" class="thumb-img" alt="Photo">
                                    <?php else: ?>
                                        <div class="thumb-placeholder">?</div>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= htmlspecialchars($cert['certificate_number']) ?></strong></td>
                                <td><?= htmlspecialchars($cert['student_name']) ?></td>
                                <td><?= htmlspecialchars($cert['program']) ?></td>
                                <td><?= htmlspecialchars($cert['specialization'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($cert['issue_date']) ?></td>
                                <td class="status-<?= $cert['status'] ?>"><?= strtoupper($cert['status']) ?></td>
                                <td class="actions">
                                    <a href="?edit=<?= $cert['id'] ?>" class="btn-edit">Edit</a>
                                    <form method="post" style="display:inline" onsubmit="return confirm('Delete this certificate?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $cert['id'] ?>">
                                        <button type="submit" class="btn-delete">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
