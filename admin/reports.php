<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

include '../components/connect.php';

$error   = '';
$success = '';

// --- ADD REPORT ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_report'])) {
    $patient_id     = trim($_POST['patient_id'] ?? '');
    $doctor_id      = trim($_POST['doctor_id'] ?? '');
    $msg            = trim($_POST['msg'] ?? '');
    $reply          = trim($_POST['reply'] ?? '');
    $delivered_date = trim($_POST['delivered_date'] ?? '');

    if ($patient_id === '' || $doctor_id === '' || $msg === '' || $delivered_date === '') {
        $error = 'Please fill in all required fields.';
    } else {
        $id   = unique_id();
        $stmt = $CONN->prepare("INSERT INTO report (id, patient_id, doctor_id, msg, reply, delivered_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $patient_id, $doctor_id, $msg, $reply, $delivered_date]);
        $success = 'Report added successfully!';
    }
}

// --- DELETE REPORT ---
if (isset($_GET['delete'])) {
    $stmt = $CONN->prepare("DELETE FROM report WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $success = 'Report deleted successfully!';
}

// --- EDIT REPORT (load) ---
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $CONN->prepare("SELECT * FROM report WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- UPDATE REPORT ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_report'])) {
    $edit_id        = $_POST['edit_id'];
    $patient_id     = trim($_POST['patient_id'] ?? '');
    $doctor_id      = trim($_POST['doctor_id'] ?? '');
    $msg            = trim($_POST['msg'] ?? '');
    $reply          = trim($_POST['reply'] ?? '');
    $delivered_date = trim($_POST['delivered_date'] ?? '');

    if ($patient_id === '' || $doctor_id === '' || $msg === '' || $delivered_date === '') {
        $error = 'Please fill in all required fields.';
    } else {
        $stmt = $CONN->prepare("UPDATE report SET patient_id=?, doctor_id=?, msg=?, reply=?, delivered_date=? WHERE id=?");
        $stmt->execute([$patient_id, $doctor_id, $msg, $reply, $delivered_date, $edit_id]);
        header('Location: reports.php?updated=1');
        exit();
    }
}

if (isset($_GET['updated'])) {
    $success = 'Report updated successfully!';
}

// --- FETCH ALL REPORTS ---
$reports = $CONN->query("
    SELECT r.*, 
           p.name as patient_name, 
           d.name as doctor_name
    FROM report r
    LEFT JOIN patients p ON r.patient_id = p.id
    LEFT JOIN doctors  d ON r.doctor_id  = d.id
    ORDER BY r.delivered_date DESC
")->fetchAll(PDO::FETCH_ASSOC);

// --- FETCH PATIENTS & DOCTORS FOR DROPDOWNS ---
$patients = $CONN->query("SELECT id, name FROM patients ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
$doctors  = $CONN->query("SELECT id, name FROM doctors WHERE status = 'Active' ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

$total_reports    = count($reports);
$replied_count    = 0;
$unreplied_count  = 0;
foreach ($reports as $r) {
    if (trim($r['reply']) !== '') {
        $replied_count++;
    } else {
        $unreplied_count++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports — DentiCare Admin</title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <i class="bx bx-shield-quarter"></i>
            <span>DentiCare Admin</span>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php"><i class="bx bx-grid-alt"></i> Dashboard</a>
            <a href="manage_doctors.php"><i class="bx bx-plus-medical"></i> Doctors</a>
            <a href="manage_patients.php"><i class="bx bx-user"></i> Patients</a>
            <a href="appointments.php"><i class="bx bx-calendar"></i> Appointments</a>
            <a href="prescriptions.php"><i class="bx bx-capsule"></i> Prescriptions</a>
            <a href="services.php"><i class="bx bx-list-ul"></i> Services</a>
            <a href="income.php"><i class="bx bx-wallet"></i> Income</a>
            <a href="insurance.php"><i class="bx bx-shield"></i> Insurance</a>
            <a href="reports.php" class="active"><i class="bx bx-file"></i> Reports</a>
            <a href="logout.php" class="logout-link"><i class="bx bx-log-out"></i> Logout</a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="admin-topbar">
            <h1>Reports Management</h1>
            <p><?= date('l, F j, Y') ?></p>
        </header>

        <?php if ($success): ?>
            <div class="alert-success"><i class="bx bx-check-circle"></i> <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-error"><i class="bx bx-error-circle"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- STAT CARDS -->
        <div class="stat-cards">
            <div class="stat-card">
                <i class="bx bx-file"></i>
                <div>
                    <h3><?= $total_reports ?></h3>
                    <p>Total Reports</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="bx bx-check-circle"></i>
                <div>
                    <h3><?= $replied_count ?></h3>
                    <p>Replied</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="bx bx-time"></i>
                <div>
                    <h3><?= $unreplied_count ?></h3>
                    <p>Awaiting Reply</p>
                </div>
            </div>
        </div>

        <!-- ADD / EDIT FORM -->
        <div class="admin-card">
            <div class="admin-card-head">
                <h3><?= $edit ? 'Edit Report' : 'Add New Report' ?></h3>
            </div>

            <form method="POST" action="reports.php">
                <?php if ($edit): ?>
                    <input type="hidden" name="edit_id" value="<?= htmlspecialchars($edit['id']) ?>">
                <?php endif; ?>

                <div class="form-row">
                    <div class="form-group">
                        <label>Patient</label>
                        <select name="patient_id" required>
                            <option value="" disabled <?= !$edit ? 'selected' : '' ?>>Select patient</option>
                            <?php foreach ($patients as $pat): ?>
                                <option value="<?= htmlspecialchars($pat['id']) ?>"
                                    <?= (isset($edit['patient_id']) && $edit['patient_id'] == $pat['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($pat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Doctor</label>
                        <select name="doctor_id" required>
                            <option value="" disabled <?= !$edit ? 'selected' : '' ?>>Select doctor</option>
                            <?php foreach ($doctors as $doc): ?>
                                <option value="<?= htmlspecialchars($doc['id']) ?>"
                                    <?= (isset($edit['doctor_id']) && $edit['doctor_id'] == $doc['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($doc['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Delivered Date</label>
                        <input type="date" name="delivered_date" required
                               value="<?= htmlspecialchars($edit['delivered_date'] ?? date('Y-m-d')) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Report / Message <span style="color:red">*</span></label>
                    <textarea name="msg" rows="4" placeholder="Enter report details or patient message..." required><?= htmlspecialchars($edit['msg'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>Doctor's Reply <span style="color:#64748b; font-weight:400;">(optional)</span></label>
                    <textarea name="reply" rows="3" placeholder="Enter doctor's reply or notes..."><?= htmlspecialchars($edit['reply'] ?? '') ?></textarea>
                </div>

                <div class="flex-btn">
                    <?php if ($edit): ?>
                        <button type="submit" name="update_report" class="btn">Update Report</button>
                        <a href="reports.php" class="option-btn">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="add_report" class="btn">Add Report</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- REPORTS TABLE -->
        <div class="admin-card">
            <div class="admin-card-head">
                <h3>All Reports (<?= $total_reports ?>)</h3>
            </div>

            <?php if ($total_reports > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Report</th>
                            <th>Reply</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($reports as $rep): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($rep['patient_name'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($rep['doctor_name'] ?? 'N/A') ?></td>
                            <td style="max-width:200px;">
                                <?= htmlspecialchars(strlen($rep['msg']) > 60 ? substr($rep['msg'], 0, 60) . '...' : $rep['msg']) ?>
                            </td>
                            <td style="max-width:200px;">
                                <?php if (trim($rep['reply']) !== ''): ?>
                                    <?= htmlspecialchars(strlen($rep['reply']) > 60 ? substr($rep['reply'], 0, 60) . '...' : $rep['reply']) ?>
                                <?php else: ?>
                                    <span style="color:#94a3b8; font-style:italic;">No reply yet</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($rep['delivered_date']) ?></td>
                            <td>
                                <?php if (trim($rep['reply']) !== ''): ?>
                                    <span class="badge confirmed">Replied</span>
                                <?php else: ?>
                                    <span class="badge pending">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="reports.php?edit=<?= $rep['id'] ?>" class="action-btn edit-btn">
                                    <i class="bx bx-edit"></i> Edit
                                </a>
                                <a href="reports.php?delete=<?= $rep['id'] ?>"
                                   class="action-btn delete-btn"
                                   onclick="return confirm('Delete this report?')">
                                    <i class="bx bx-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <p class="empty-msg">No reports found. Add your first report above.</p>
            <?php endif; ?>
        </div>

    </main>
</div>

</body>
</html>