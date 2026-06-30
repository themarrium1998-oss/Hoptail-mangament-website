<?php ob_start(); ?>
<?php
include 'components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}

$search  = trim($_POST['search_service'] ?? $_GET['search_service'] ?? '');
$keyword = '%' . $search . '%';

$doctors  = [];
$services = [];

if ($search !== '') {
    // Search doctors
    $doc_stmt = $CONN->prepare("SELECT id, name, specialization, experience, gender, profile FROM doctors WHERE status = 'Active' AND (name LIKE :kw OR specialization LIKE :kw2) ORDER BY name ASC");
    $doc_stmt->execute([':kw' => $keyword, ':kw2' => $keyword]);
    $doctors = $doc_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Search services
    $svc_stmt = $CONN->prepare("SELECT * FROM services WHERE status = 'Active' AND (name LIKE :kw OR department LIKE :kw2 OR services_detail LIKE :kw3) ORDER BY name ASC");
    $svc_stmt->execute([':kw' => $keyword, ':kw2' => $keyword, ':kw3' => $keyword]);
    $services = $svc_stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<?php include 'components/user_header.php'; ?>

<!-- PAGE BANNER -->
<div class="banner">
    <div class="detail">
        <h1>Search Results</h1>
        <p>
            <?php if ($search !== ''): ?>
                Showing results for "<strong><?php echo htmlspecialchars($search); ?></strong>"
            <?php else: ?>
                Enter a search term to find doctors and services.
            <?php endif; ?>
        </p>
        <span><a href="home.php">Back to Home</a><i class="bx bxs-right-arrow-alt"></i></span>
    </div>
</div>

<!-- SEARCH RESULTS -->
<div class="search-results-section">

    <?php if ($search === ''): ?>
        <div class="no-results">
            <i class="bx bx-search-alt"></i>
            <h3>Start Searching</h3>
            <p>Use the search bar above to find doctors or services.</p>
        </div>

    <?php elseif (count($doctors) === 0 && count($services) === 0): ?>
        <div class="no-results">
            <i class="bx bx-search-alt"></i>
            <h3>No Results Found</h3>
            <p>No doctors or services matched "<strong><?php echo htmlspecialchars($search); ?></strong>". Try a different keyword.</p>
            <a href="home.php" class="btn">Back to Home</a>
        </div>

    <?php else: ?>

        <!-- DOCTORS RESULTS -->
        <?php if (count($doctors) > 0): ?>
        <div class="results-block">
            <div class="results-heading">
                <span class="tag">Doctors</span>
                <h2><?php echo count($doctors); ?> Doctor<?php echo count($doctors) > 1 ? 's' : ''; ?> Found</h2>
            </div>

            <div class="results-grid">
                <?php foreach ($doctors as $doc): ?>
                <div class="result-card doctor-card">
                    <div class="result-card-image">
                        <img src="image/<?php echo htmlspecialchars($doc['profile']); ?>" alt="<?php echo htmlspecialchars($doc['name']); ?>"
                             onerror="this.src='image/doctor 1.avif'">
                    </div>
                    <div class="result-card-content">
                        <h3><?php echo htmlspecialchars($doc['name']); ?></h3>
                        <span class="specialization"><?php echo htmlspecialchars($doc['specialization']); ?></span>
                        <p><i class="bx bx-time-five"></i> <?php echo htmlspecialchars($doc['experience']); ?> years experience</p>
                        <p><i class="bx bx-user"></i> <?php echo htmlspecialchars($doc['gender']); ?></p>
                        <a href="contact.php" class="result-btn">Book Appointment</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- SERVICES RESULTS -->
        <?php if (count($services) > 0): ?>
        <div class="results-block">
            <div class="results-heading">
                <span class="tag">Services</span>
                <h2><?php echo count($services); ?> Service<?php echo count($services) > 1 ? 's' : ''; ?> Found</h2>
            </div>

            <div class="results-grid">
                <?php foreach ($services as $svc): ?>
                <div class="result-card service-card">
                    <div class="result-card-icon">
                        <i class="bx bx-plus-medical"></i>
                    </div>
                    <div class="result-card-content">
                        <h3><?php echo htmlspecialchars($svc['name']); ?></h3>
                        <span class="specialization"><?php echo htmlspecialchars($svc['department']); ?></span>
                        <p><?php echo htmlspecialchars($svc['services_detail']); ?></p>
                        <?php if ($svc['price']): ?>
                            <p class="price"><i class="bx bx-wallet"></i> $<?php echo htmlspecialchars($svc['price']); ?></p>
                        <?php endif; ?>
                        <a href="contact.php" class="result-btn">Book This Service</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    <?php endif; ?>

</div>

<?php include 'components/user_footer.php'; ?>

</body>
</html>
<?php ob_end_flush(); ?>