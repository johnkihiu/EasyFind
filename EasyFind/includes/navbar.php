<?php
/** Shared navbar. Expects includes/auth.php already loaded. */
$base = basePath();
$role = currentRole();
?>

<nav class="navbar">
    <div class="container navbar-inner">

        <!-- Logo -->
        <a href="<?= $base ?>index.php" class="brand">
            <img src="<?= $base ?>assets/images/logo.png" alt="EasyFind Logo">

            <div class="brand-text">
                <span class="brand-title">EasyFind</span>
                <small class="brand-subtitle">MUT EDITION</small>
            </div>
        </a>

        <!-- Navigation -->
        <div class="nav-links">

            <a href="<?= $base ?>index.php">Home</a>

            <a href="<?= $base ?>student/search.php">Find Housing</a>

            <?php if (!isLoggedIn()): ?>

                <a href="<?= $base ?>login.php">Login</a>

                <a href="<?= $base ?>register.php" class="btn btn-primary btn-sm">
                    Get Started
                </a>

            <?php else: ?>

                <?php if ($role === 'student'): ?>

                    <a href="<?= $base ?>student/dashboard.php">Dashboard</a>

                <?php elseif ($role === 'landlord'): ?>

                    <a href="<?= $base ?>landlord/dashboard.php">Dashboard</a>

                <?php elseif ($role === 'agent'): ?>

                    <a href="<?= $base ?>agent/dashboard.php">Dashboard</a>

                <?php elseif ($role === 'admin'): ?>

                    <a href="<?= $base ?>admin/dashboard.php">Dashboard</a>

                <?php endif; ?>

                <span class="welcome-user">
                    Hi, <?= e($_SESSION['full_name']) ?>
                </span>

                <a href="<?= $base ?>logout.php" class="btn btn-outline btn-sm">
                    Logout
                </a>

            <?php endif; ?>

        </div>

    </div>
</nav>