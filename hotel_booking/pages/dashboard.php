<?php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect(SITE_URL . '/pages/login.php');
}

$user = getUser();
$user_id = $_SESSION['user_id'];

// Get user bookings
$bookings_query = "SELECT p.*, h.nama as hotel_nama, k.jenis_kamar, 
                   pb.status as payment_status
                   FROM pemesanan p
                   JOIN kamar k ON p.id_kamar = k.id_kamar
                   JOIN hotel h ON k.id_hotel = h.id_hotel
                   LEFT JOIN pembayaran pb ON p.id_pemesanan = pb.id_pemesanan
                   WHERE p.id_user = '$user_id'
                   ORDER BY p.created_at DESC
                   LIMIT 5";
$bookings_result = mysqli_query($conn, $bookings_query);

// Get statistics
$total_bookings_query = "SELECT COUNT(*) as total FROM pemesanan WHERE id_user = '$user_id'";
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, $total_bookings_query))['total'];

$pending_query = "SELECT COUNT(*) as total FROM pemesanan WHERE id_user = '$user_id' AND status_pemesanan = 'Pending'";
$pending_bookings = mysqli_fetch_assoc(mysqli_query($conn, $pending_query))['total'];

$confirmed_query = "SELECT COUNT(*) as total FROM pemesanan WHERE id_user = '$user_id' AND status_pemesanan = 'Confirmed'";
$confirmed_bookings = mysqli_fetch_assoc(mysqli_query($conn, $confirmed_query))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .dashboard-container {
            padding: 40px 0;
            min-height: 80vh;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }
        .stat-value {
            font-size: 36px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 8px;
        }
        .stat-label {
            color: var(--gray);
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }
        table th {
            background: var(--light-gray);
            padding: 16px;
            text-align: left;
            font-weight: 600;
            color: var(--dark);
        }
        table td {
            padding: 16px;
            border-bottom: 1px solid var(--border);
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-badge.pending {
            background: #fff4e6;
            color: #FFC107;
        }
        .status-badge.confirmed {
            background: #d4f4dd;
            color: #00B14F;
        }
        .status-badge.completed {
            background: #e3f2fd;
            color: #0064D2;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container dashboard-container">
        <h1 style="font-size: 36px; margin-bottom: 32px;">Dashboard</h1>
        
        <!-- Welcome Card -->
        <div class="card" style="margin-bottom: 32px;">
            <h2>Selamat Datang, <?php echo $user['nama_lengkap']; ?>! 👋</h2>
            <p style="color: var(--gray); margin-top: 8px;">
                Email: <?php echo $user['email']; ?><br>
                Telepon: <?php echo $user['no_telepon']; ?>
            </p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo $total_bookings; ?></div>
                <div class="stat-label">Total Booking</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $pending_bookings; ?></div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $confirmed_bookings; ?></div>
                <div class="stat-label">Confirmed</div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="card">
            <h3>Booking Terbaru</h3>
            <?php if (mysqli_num_rows($bookings_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID Booking</th>
                            <th>Hotel</th>
                            <th>Kamar</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($booking = mysqli_fetch_assoc($bookings_result)): ?>
                        <tr>
                            <td><?php echo $booking['id_pemesanan']; ?></td>
                            <td><?php echo $booking['hotel_nama']; ?></td>
                            <td><?php echo $booking['jenis_kamar']; ?></td>
                            <td><?php echo date('d M Y', strtotime($booking['tanggal_masuk'])); ?></td>
                            <td><?php echo date('d M Y', strtotime($booking['tanggal_keluar'])); ?></td>
                            <td><?php echo formatRupiah($booking['total_harga']); ?></td>
                            <td><span class="status-badge <?php echo strtolower($booking['status_pemesanan']); ?>">
                                <?php echo $booking['status_pemesanan']; ?>
                            </span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; padding: 40px; color: var(--gray);">
                    Belum ada booking. <a href="<?php echo SITE_URL; ?>/pages/search.php">Cari hotel sekarang!</a>
                </p>
            <?php endif; ?>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
