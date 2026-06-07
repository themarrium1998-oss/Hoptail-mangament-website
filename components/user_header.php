
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DentiCare</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="./css/user_style.css?v=<?php echo time(); ?>">
</head>
<body>
<!-- your header div starts here -->
<div class="header">
    <section class="flex">

        <!-- LOGO -->
        <img src="./image/header_logo.avif" width="130" alt="hospital logo">

        <!-- NAVBAR -->
        <nav class="navbar">
            <a href="home.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="team.php">Doctors</a>
            <a href="contact.php">Contact</a>
        </nav>

        <!-- ICONS -->
        <div class="icons">

            <!-- Search icon -->
            <div id="search-btn" class="bx bx-search-alt-2"></div>

            <!-- User icon -->
            <div id="user-btn" class="bx bx-user"></div>

            <!-- Hamburger + role popup -->
            <div class="menu-wrapper" id="menuWrapper">
                <div id="menu-btn" class="bx bx-menu"></div>

                <div class="role-popup" id="rolePopup">
                    <?php if (isset($_COOKIE["user_id"])): ?>
                        <a href="patient/dashboard.php" class="role-btn patients">
                            <i class="bx bx-grid-alt"></i> Dashboard
                        </a>
                    <?php else: ?>
                        <a href="patient/login.php" class="role-btn patients">
                            <i class="bx bx-user"></i> For Patients
                        </a>
                    <?php endif; ?>

                    <div class="role-divider"></div>

                    <a href="doctor/login.php" class="role-btn doctors">
                        <i class="bx bx-plus-medical"></i> For Doctors
                    </a>

                    <div class="role-divider"></div>

                    <a href="admin/login.php" class="role-btn admins">
                        <i class="bx bx-shield"></i> For Admins
                    </a>
                </div>
            </div>

        </div>

    </section>
</div> 

<!-- Search overlay -->
<div class="search-overlay" id="searchOverlay">
    <div class="search-box">
        <i class="bx bx-search-alt-2"></i>
        <form action="search_service.php" method="post" style="flex:1; display:flex;">
            <input type="text" name="search_service"
                   placeholder="Search services, doctors..."
                   required maxlength="100">
        </form>
        <button class="close-search" id="closeSearch" type="button">
            <i class="bx bx-x"></i>
        </button>

    </div>
</div>
</body>
</html>

 