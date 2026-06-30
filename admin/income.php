<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

include '../components/connect.php';

$error   = '';
$success = '';

// --- ADD INCOME ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_income'])) {
    $doctor      = trim($_POST['doctor'] ?? '');
    $patient     = trim($_POST['patient'] ?? '');
    $amount_paid = trim($_POST['amount_paid'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $full_name   = trim($_POST['full_name'] ?? '');
    $date_discharge = trim($_POST['date_discharge'] ?? '');

    if ($doctor === '' || $patient === '' || $amount_paid === '' || $description === '' || $full_name === '' || $date_discharge === '') {
        $error = 'Please fill in all fields.';
    } else {
        $id   = unique_id();
        $stmt = $CONN->prepare("INSERT INTO income (id, user_id, doctor, patient, amount_paid, description, full_name, date_discharge) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $_SESSION['admin_id'], $doctor, $patient, $amount_paid, $description, $full_name, $date_discharge]);
        $success = 'Income record added successfully!';
    }
}

// --- DELETE INCOME ---
if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    $stmt   = $CONN->prepare("DELETE FROM income WHERE id = ?");
    $stmt->execute([$del_id]);
    $success = 'Income record deleted successfully!';
}

// --- EDIT INCOME (load) ---
$edit_income = null;
if (isset($_GET['edit'])) {
    $stmt        = $CONN->prepare("SELECT * FROM income WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_income = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- UPDATE INCOME ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_income'])) {
    $edit_id     = $_POST['edit_id'];
    $doctor      = trim($_POST['doctor'] ?? '');
    $patient     = trim($_POST['patient'] ?? '');
    $amount_paid = trim($_POST['amount_paid'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $full_name   = trim($_POST['full_name'] ?? '');
    $date_discharge = trim($_POST['date_discharge'] ?? '');

    if ($doctor === '' || $patient === '' || $amount_paid === '' || $description === '' || $full_name === '' || $date_discharge === '') {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $CONN->prepare("UPDATE income SET doctor=?, patient=?, amount_paid=?, description=?, full_name=?, date_discharge=? WHERE id=?");
        $stmt->execute([$doctor, $patient, $amount_paid, $description, $full_name, $date_discharge, $edit_id]);
        header('Location: income.php?updated=1');
        exit();
    }
}

if (isset($_GET['updated'])) {
    $success = 'Income record updated successfully!';
}

// --- FETCH ALL INCOME ---
$incomes = $CONN->query("SELECT * FROM income ORDER BY date_discharge DESC")->fetchAll(PDO::FETCH_ASSOC);

// --- TOTAL INCOME ---
$total = $CONN->query("SELECT SUM(amount_paid) FROM income")->fetchColumn();
$total = $total ?? 0;

// --- FETCH DOCTORS FOR DROPDOWN ---
$doctors = $CONN->query("SELECT id, name FROM doctors WHERE status = 'Active' ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

// --- FETCH PATIENTS FOR DROPDOWN ---
$patients = $CONN->query("SELECT id, name FROM patients ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Income — DentiCare Admin</title>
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
            <a href="income.php" class="active"><i class="bx bx-wallet"></i> Income</a>
            <a href="insurance.php"><i class="bx bx-shield"></i> Insurance</a>
            <a href="reports.php"><i class="bx bx-file"></i> Reports</a>
            <a href="logout.php" class="logout-link"><i class="bx bx-log-out"></i> Logout</a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="admin-topbar">
            <h1>Income Management</h1>
            <p><?= date('l, F j, Y') ?></p>
        </header>

        <?php if ($success): ?>
            <div class="alert-success"><i class="bx bx-check-circle"></i> <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-error"><i class="bx bx-error-circle"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- TOTAL INCOME CARD -->
        <div class="stat-cards">
            <div class="stat-card">
                <i class="bx bx-wallet"></i>
                <div>
                    <h3>$<?= number_format($total, 2) ?></h3>
                    <p>Total Income</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="bx bx-receipt"></i>
                <div>
                    <h3><?= count($incomes) ?></h3>
                    <p>Total Records</p>
                </div>
            </div>
        </div>

        <!-- ADD / EDIT FORM -->
        <div class="admin-card">
            <div class="admin-card-head">
                <h3><?= $edit_income ? 'Edit Income Record' : 'Add Income Record' ?></h3>
            </div>

            <form method="POST" action="income.php">
                <?php if ($edit_income): ?>
                    <input type="hidden" name="edit_id" value="<?= htmlspecialchars($edit_income['id']) ?>">
                <?php endif; ?>

                <div class="form-row">
                    <div class="form-group">
                        <label>Patient Full Name</label>
                        <input type="text" name="full_name" placeholder="e.g. John Doe" required
                               value="<?= htmlspecialchars($edit_income['full_name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Amount Paid ($)</label>
                        <input type="number" name="amount_paid" placeholder="e.g. 250" required
                               value="<?= htmlspecialchars($edit_income['amount_paid'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Doctor</label>
                        <select name="doctor" required>
                            <option value="" disabled <?= !$edit_income ? 'selected' : '' ?>>Select doctor</option>
                            <?php foreach ($doctors as $doc): ?>
                                <option value="<?= htmlspecialchars($doc['name']) ?>"
                                    <?= (isset($edit_income['doctor']) && $edit_income['doctor'] === $doc['name']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($doc['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Patient (Registered)</label>
                        <select name="patient" required>
                            <option value="" disabled <?= !$edit_income ? 'selected' : '' ?>>Select patient</option>
                            <?php foreach ($patients as $pat): ?>
                                <option value="<?= htmlspecialchars($pat['name']) ?>"
                                    <?= (isset($edit_income['patient']) && $edit_income['patient'] === $pat['name']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($pat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Discharge Date</label>
                        <input type="date" name="date_discharge" required
                               value="<?= htmlspecialchars($edit_income['date_discharge'] ?? date('Y-m-d')) ?>">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" name="description" placeholder="e.g. Teeth whitening treatment" required
                               value="<?= htmlspecialchars($edit_income['description'] ?? '') ?>">
                    </div>
                </div>

                <div class="flex-btn">
                    <?php if ($edit_income): ?>
                        <button type="submit" name="update_income" class="btn">Update Record</button>
                        <a href="income.php" class="option-btn">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="add_income" class="btn">Add Record</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- INCOME TABLE -->
        <div class="admin-card">
            <div class="admin-card-head">
                <h3>All Income Records (<?= count($incomes) ?>)</h3>
            </div>

            <?php if (count($incomes) > 0): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient Name</th>
                            <th>Registered As</th>
                            <th>Doctor</th>
                            <th>Amount</th>
                            <th>Description</th>
                            <th>Discharge Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($incomes as $inc): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($inc['full_name']) ?></td>
                            <td><?= htmlspecialchars($inc['patient']) ?></td>
                            <td><?= htmlspecialchars($inc['doctor']) ?></td>
                            <td><strong>$<?= number_format($inc['amount_paid'], 2) ?></strong></td>
                            <td><?= htmlspecialchars($inc['description']) ?></td>
                            <td><?= htmlspecialchars($inc['date_discharge']) ?></td>
                            <td>
                                <a href="income.php?edit=<?= $inc['id'] ?>" class="action-btn edit-btn">
                                    <i class="bx bx-edit"></i> Edit
                                </a>
                                <a href="income.php?delete=<?= $inc['id'] ?>"
                                   class="action-btn delete-btn"
                                   onclick="return confirm('Delete this income record?')">
                                    <i class="bx bx-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <p class="empty-msg">No income records yet. Add your first record above.</p>
            <?php endif; ?>
        </div>

    </main>
</div>

</body>
</html>