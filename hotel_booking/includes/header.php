<nav>
    <div class="nav-container">
        <a href="<?php echo SITE_URL; ?>" class="logo">🏨 <?php echo SITE_NAME; ?></a>
        <ul class="nav-menu">
            <li><a href="<?php echo SITE_URL; ?>">Beranda</a></li>
            <li><a href="<?php echo SITE_URL; ?>/pages/search.php">Hotel</a></li>
            <?php if (isLoggedIn()): ?>
                <li><a href="<?php echo SITE_URL; ?>/pages/dashboard.php">Dashboard</a></li>
                <li><a href="<?php echo SITE_URL; ?>/pages/my_bookings.php">Booking Saya</a></li>
            <?php endif; ?>
        </ul>
        <div style="display: flex; gap: 12px;">
            <?php if (isLoggedIn()): ?>
                <?php $user = getUser(); ?>
                <span style="display: flex; align-items: center; gap: 8px; font-weight: 600;">
                    👤 <?php echo $user['nama_lengkap']; ?>
                </span>
                <a href="<?php echo SITE_URL; ?>/pages/logout.php" class="nav-btn" style="background: var(--danger);">Logout</a>
            <?php else: ?>
                <a href="<?php echo SITE_URL; ?>/pages/login.php" class="nav-btn outline">Masuk</a>
                <a href="<?php echo SITE_URL; ?>/pages/register.php" class="nav-btn">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
