<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

include '../components/connect.php';

$error   = '';
$success = '';

// --- ADD SERVICE ---
if (isset($_POST['add_service'])) {
    $name            = trim($_POST['name'] ?? '');
    $price           = trim($_POST['price'] ?? '');
    $department      = trim($_POST['department'] ?? '');
    $services_detail = trim($_POST['services_detail'] ?? '');
    $status          = trim($_POST['status'] ?? 'Active');

    if ($name === '' || $price === '' || $department === '' || $services_detail === '') {
        $error = 'Please fill in all fields.';
    } else {
        $id   = unique_id();
        $stmt = $CONN->prepare("INSERT INTO services (id, name, price, department, services_detail, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $name, $price, $department, $services_detail, $status]);
        $success = 'Service added successfully!';
    }
}

// --- DELETE SERVICE ---
if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    $stmt   = $CONN->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$del_id]);
    $success = 'Service deleted successfully!';
}

// --- EDIT SERVICE (load) ---
$edit_service = null;
if (isset($_GET['edit'])) {
    $edit_id      = $_GET['edit'];
    $stmt         = $CONN->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_service = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- UPDATE SERVICE ---
if (isset($_POST['update_service'])) {
    $edit_id         = $_POST['edit_id'];
    $name            = trim($_POST['name'] ?? '');
    $price           = trim($_POST['price'] ?? '');
    $department      = trim($_POST['department'] ?? '');
    $services_detail = trim($_POST['services_detail'] ?? '');
    $status          = trim($_POST['status'] ?? 'Active');

    if ($name === '' || $price === '' || $department === '' || $services_detail === '') {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $CONN->prepare("UPDATE services SET name=?, price=?, department=?, services_detail=?, status=? WHERE id=?");
        $stmt->execute([$name, $price, $department, $services_detail, $status, $edit_id]);
        $success = 'Service updated successfully!';
        $edit_service = null;
        header('Location: services.php?updated=1');
        exit();
    }
}

if (isset($_GET['updated'])) {
    $success = 'Service updated successfully!';
}

// --- FETCH ALL SERVICES ---
$services = $CONN->query("SELECT * FROM services ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Services — DentiCare Admin</title>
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
            <a href="services.php" class="active"><i class="bx bx-list-ul"></i> Services</a>
            <a href="logout.php" class="logout-link"><i class="bx bx-log-out"></i> Logout</a>
            <a href="income.php"><i class="bx bx-wallet"></i> Income</a>
            <a href="insurance.php"><i class="bx bx-shield"></i> Insurance</a>
            <a href="reports.php"><i class="bx bx-file"></i> Reports</a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="admin-topbar">
            <h1>Manage Services</h1>
            <p><?= date('l, F j, Y') ?></p>
        </header>

        <?php if ($success): ?>
            <div class="alert-box success"><i class="bx bx-check-circle"></i> <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-box error"><i class="bx bx-error-circle"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- ADD / EDIT FORM -->
        <div class="admin-form-box">
            <h2><?= $edit_service ? 'Edit Service' : 'Add New Service' ?></h2>

            <form method="POST" action="services.php">
                <?php if ($edit_service): ?>
                    <input type="hidden" name="edit_id" value="<?= htmlspecialchars($edit_service['id']) ?>">
                <?php endif; ?>

                <div class="form-row">
                    <div class="form-group">
                        <label>Service Name</label>
                        <input type="text" name="name" placeholder="e.g. Teeth Whitening" required
                               value="<?= htmlspecialchars($edit_service['name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Price ($)</label>
                        <input type="number" name="price" placeholder="e.g. 150" required
                               value="<?= htmlspecialchars($edit_service['price'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Department</label>
                        <select name="department" required>
                            <option value="" disabled <?= !$edit_service ? 'selected' : '' ?>>Select department</option>
                            <?php
                            $departments = [
                                'General Checkups & Cleaning',
                                'Teeth Whitening',
                                'Orthodontics & Braces',
                                'Dental Implants',
                                'Root Canal Treatment',
                                'Pediatric Dentistry',
                                'Digital X-Ray & Diagnostics',
                                'Oral & Maxillofacial Surgery',
                            ];
                            foreach ($departments as $dept): ?>
                                <option value="<?= htmlspecialchars($dept) ?>"
                                    <?= (isset($edit_service['department']) && $edit_service['department'] === $dept) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($dept) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="Active"   <?= (isset($edit_service['status']) && $edit_service['status'] === 'Active')   ? 'selected' : '' ?>>Active</option>
                            <option value="Inactive" <?= (isset($edit_service['status']) && $edit_service['status'] === 'Inactive') ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Service Description</label>
                    <textarea name="services_detail" rows="3" placeholder="Describe the service..." required><?= htmlspecialchars($edit_service['services_detail'] ?? '') ?></textarea>
                </div>

                <div class="flex-btn">
                    <?php if ($edit_service): ?>
                        <button type="submit" name="update_service" class="btn">Update Service</button>
                        <a href="services.php" class="option-btn">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="add_service" class="btn">Add Service</button>
                    <?php endif; ?>
                </div>

            </form>
        </div>

        <!-- SERVICES TABLE -->
        <div class="admin-table-box">
            <h2>All Services <span>(<?= count($services) ?>)</span></h2>

            <?php if (count($services) > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($services as $svc): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($svc['name']) ?></td>
                        <td><?= htmlspecialchars($svc['department']) ?></td>
                        <td>$<?= htmlspecialchars($svc['price']) ?></td>
                        <td>
                            <span class="badge <?= $svc['status'] === 'Active' ? 'badge-success' : 'badge-danger' ?>">
                                <?= htmlspecialchars($svc['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="services.php?edit=<?= $svc['id'] ?>" class="action-btn edit-btn">
                                <i class="bx bx-edit"></i> Edit
                            </a>
                            <a href="services.php?delete=<?= $svc['id'] ?>"
                               class="action-btn delete-btn"
                               onclick="return confirm('Delete this service?')">
                                <i class="bx bx-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p style="text-align:center; padding:2rem; color:var(--text-secondary);">
                    No services added yet. Use the form above to add your first service.
                </p>
            <?php endif; ?>
        </div>

    </main>
</div>

</body>
</html>