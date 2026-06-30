<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

include '../components/connect.php';

$error   = '';
$success = '';

// --- ADD INSURANCE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_insurance'])) {
    $patient_id      = trim($_POST['patient_id'] ?? '');
    $patient_name    = trim($_POST['patient_name'] ?? '');
    $dob             = trim($_POST['dob'] ?? '');
    $gender          = trim($_POST['gender'] ?? '');
    $treatment       = trim($_POST['treatment'] ?? '');
    $disease         = trim($_POST['disease'] ?? '');
    $amount          = trim($_POST['amount'] ?? '');
    $from_date       = trim($_POST['from_date'] ?? '');
    $to_date         = trim($_POST['to_date'] ?? '');
    $approval_status = trim($_POST['approval_status'] ?? 'Pending');

    if ($patient_name === '' || $dob === '' || $gender === '' || $treatment === '' || $disease === '' || $amount === '' || $from_date === '' || $to_date === '') {
        $error = 'Please fill in all fields.';
    } else {
        $id   = unique_id();
        $stmt = $CONN->prepare("INSERT INTO insurance (id, patient_id, patient_name, dob, gender, treatment, disease, amount, from_date, to_date, approval_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $patient_id, $patient_name, $dob, $gender, $treatment, $disease, $amount, $from_date, $to_date, $approval_status]);
        $success = 'Insurance record added successfully!';
    }
}

// --- DELETE INSURANCE ---
if (isset($_GET['delete'])) {
    $stmt = $CONN->prepare("DELETE FROM insurance WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $success = 'Insurance record deleted successfully!';
}

// --- EDIT INSURANCE (load) ---
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $CONN->prepare("SELECT * FROM insurance WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- UPDATE INSURANCE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_insurance'])) {
    $edit_id         = $_POST['edit_id'];
    $patient_id      = trim($_POST['patient_id'] ?? '');
    $patient_name    = trim($_POST['patient_name'] ?? '');
    $dob             = trim($_POST['dob'] ?? '');
    $gender          = trim($_POST['gender'] ?? '');
    $treatment       = trim($_POST['treatment'] ?? '');
    $disease         = trim($_POST['disease'] ?? '');
    $amount          = trim($_POST['amount'] ?? '');
    $from_date       = trim($_POST['from_date'] ?? '');
    $to_date         = trim($_POST['to_date'] ?? '');
    $approval_status = trim($_POST['approval_status'] ?? 'Pending');

    if ($patient_name === '' || $dob === '' || $gender === '' || $treatment === '' || $disease === '' || $amount === '' || $from_date === '' || $to_date === '') {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $CONN->prepare("UPDATE insurance SET patient_id=?, patient_name=?, dob=?, gender=?, treatment=?, disease=?, amount=?, from_date=?, to_date=?, approval_status=? WHERE id=?");
        $stmt->execute([$patient_id, $patient_name, $dob, $gender, $treatment, $disease, $amount, $from_date, $to_date, $approval_status, $edit_id]);
        header('Location: insurance.php?updated=1');
        exit();
    }
}

if (isset($_GET['updated'])) {
    $success = 'Insurance record updated successfully!';
}

// --- FETCH ALL INSURANCE ---
$insurances = $CONN->query("SELECT * FROM insurance ORDER BY from_date DESC")->fetchAll(PDO::FETCH_ASSOC);

// --- FETCH PATIENTS FOR DROPDOWN ---
$patients = $CONN->query("SELECT id, name, dob FROM patients ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

// --- COUNTS ---
$total_count    = count($insurances);
$approved_count = $CONN->query("SELECT COUNT(*) FROM insurance WHERE approval_status = 'Approved'")->fetchColumn();
$pending_count  = $CONN->query("SELECT COUNT(*) FROM insurance WHERE approval_status = 'Pending'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Insurance — DentiCare Admin</title>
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
            <a href="insurance.php" class="active"><i class="bx bx-shield"></i> Insurance</a>
            <a href="reports.php"><i class="bx bx-file"></i> Reports</a>
            <a href="logout.php" class="logout-link"><i class="bx bx-log-out"></i> Logout</a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="admin-topbar">
            <h1>Insurance Management</h1>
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
                <i class="bx bx-shield"></i>
                <div>
                    <h3><?= $total_count ?></h3>
                    <p>Total Records</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="bx bx-check-shield"></i>
                <div>
                    <h3><?= $approved_count ?></h3>
                    <p>Approved</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="bx bx-time"></i>
                <div>
                    <h3><?= $pending_count ?></h3>
                    <p>Pending</p>
                </div>
            </div>
        </div>

        <!-- ADD / EDIT FORM -->
        <div class="admin-card">
            <div class="admin-card-head">
                <h3><?= $edit ? 'Edit Insurance Record' : 'Add Insurance Record' ?></h3>
            </div>

            <form method="POST" action="insurance.php">
                <?php if ($edit): ?>
                    <input type="hidden" name="edit_id" value="<?= htmlspecialchars($edit['id']) ?>">
                <?php endif; ?>

                <div class="form-row">
                    <div class="form-group">
                        <label>Select Patient</label>
                        <select name="patient_id" id="patient_select" onchange="fillPatientData(this)">
                            <option value="">Select registered patient</option>
                            <?php foreach ($patients as $pat): ?>
                                <option value="<?= htmlspecialchars($pat['id']) ?>"
                                        data-name="<?= htmlspecialchars($pat['name']) ?>"
                                        data-dob="<?= htmlspecialchars($pat['dob']) ?>"
                                    <?= (isset($edit['patient_id']) && $edit['patient_id'] == $pat['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($pat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Patient Full Name</label>
                        <input type="text" name="patient_name" id="patient_name" placeholder="Auto-filled or type manually" required
                               value="<?= htmlspecialchars($edit['patient_name'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" id="patient_dob" required
                               value="<?= htmlspecialchars($edit['dob'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" required>
                            <option value="" disabled <?= !$edit ? 'selected' : '' ?>>Select gender</option>
                            <option value="Male"   <?= (isset($edit['gender']) && $edit['gender'] === 'Male')   ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= (isset($edit['gender']) && $edit['gender'] === 'Female') ? 'selected' : '' ?>>Female</option>
                            <option value="Other"  <?= (isset($edit['gender']) && $edit['gender'] === 'Other')  ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Treatment</label>
                        <select name="treatment" required>
                            <option value="" disabled <?= !$edit ? 'selected' : '' ?>>Select treatment</option>
                            <?php
                            $treatments = [
                                'General Checkups & Cleaning',
                                'Teeth Whitening',
                                'Orthodontics & Braces',
                                'Dental Implants',
                                'Root Canal Treatment',
                                'Pediatric Dentistry',
                                'Digital X-Ray & Diagnostics',
                                'Oral & Maxillofacial Surgery',
                            ];
                            foreach ($treatments as $t): ?>
                                <option value="<?= htmlspecialchars($t) ?>"
                                    <?= (isset($edit['treatment']) && $edit['treatment'] === $t) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($t) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Disease / Condition</label>
                        <input type="text" name="disease" placeholder="e.g. Tooth decay" required
                               value="<?= htmlspecialchars($edit['disease'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Insurance Amount ($)</label>
                        <input type="number" name="amount" placeholder="e.g. 500" required
                               value="<?= htmlspecialchars($edit['amount'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Approval Status</label>
                        <select name="approval_status" required>
                            <option value="Pending"  <?= (isset($edit['approval_status']) && $edit['approval_status'] === 'Pending')  ? 'selected' : '' ?>>Pending</option>
                            <option value="Approved" <?= (isset($edit['approval_status']) && $edit['approval_status'] === 'Approved') ? 'selected' : '' ?>>Approved</option>
                            <option value="Rejected" <?= (isset($edit['approval_status']) && $edit['approval_status'] === 'Rejected') ? 'selected' : '' ?>>Rejected</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Coverage From</label>
                        <input type="date" name="from_date" required
                               value="<?= htmlspecialchars($edit['from_date'] ?? date('Y-m-d')) ?>">
                    </div>
                    <div class="form-group">
                        <label>Coverage To</label>
                        <input type="date" name="to_date" required
                               value="<?= htmlspecialchars($edit['to_date'] ?? '') ?>">
                    </div>
                </div>

                <div class="flex-btn">
                    <?php if ($edit): ?>
                        <button type="submit" name="update_insurance" class="btn">Update Record</button>
                        <a href="insurance.php" class="option-btn">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="add_insurance" class="btn">Add Record</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- INSURANCE TABLE -->
        <div class="admin-card">
            <div class="admin-card-head">
                <h3>All Insurance Records (<?= $total_count ?>)</h3>
            </div>

            <?php if ($total_count > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient Name</th>
                            <th>Date of Birth</th>
                            <th>Gender</th>
                            <th>Treatment</th>
                            <th>Disease</th>
                            <th>Amount</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($insurances as $ins): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($ins['patient_name']) ?></td>
                            <td><?= htmlspecialchars($ins['dob']) ?></td>
                            <td><?= htmlspecialchars($ins['gender']) ?></td>
                            <td><?= htmlspecialchars($ins['treatment']) ?></td>
                            <td><?= htmlspecialchars($ins['disease']) ?></td>
                            <td><strong>$<?= number_format($ins['amount'], 2) ?></strong></td>
                            <td><?= htmlspecialchars($ins['from_date']) ?></td>
                            <td><?= htmlspecialchars($ins['to_date']) ?></td>
                            <td>
                                <span class="badge <?= strtolower($ins['approval_status']) ?>">
                                    <?= htmlspecialchars($ins['approval_status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="insurance.php?edit=<?= $ins['id'] ?>" class="action-btn edit-btn">
                                    <i class="bx bx-edit"></i> Edit
                                </a>
                                <a href="insurance.php?delete=<?= $ins['id'] ?>"
                                   class="action-btn delete-btn"
                                   onclick="return confirm('Delete this insurance record?')">
                                    <i class="bx bx-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <p class="empty-msg">No insurance records yet. Add your first record above.</p>
            <?php endif; ?>
        </div>

    </main>
</div>

<script>
// Auto-fill patient name and DOB when selected from dropdown
function fillPatientData(select) {
    const option = select.options[select.selectedIndex];
    document.getElementById('patient_name').value = option.getAttribute('data-name') ?? '';
    document.getElementById('patient_dob').value  = option.getAttribute('data-dob') ?? '';
}
</script>

</body>
</html>