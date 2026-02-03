<?php
require_once 'config/database.php';

// Get popular hotels
$hotels_query = "SELECT h.*, 
                 (SELECT MIN(harga) FROM kamar WHERE id_hotel = h.id_hotel) as min_price 
                 FROM hotel h 
                 ORDER BY rating DESC 
                 LIMIT 8";
$hotels_result = mysqli_query($conn, $hotels_query);
if (!$hotels_result) {
    die('Query Error: ' . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Booking Hotel Online Terpercaya</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Temukan Hotel Terbaik<br>untuk Liburan Anda</h1>
            <p>Booking hotel mudah, cepat, dan terpercaya dengan harga terbaik</p>
        </div>
    </section>

    <!-- Search Box -->
    <div class="container">
        <div class="search-box">
            <div class="search-tabs">
                <button class="search-tab active">🏨 Hotel</button>
            </div>
            <form class="search-form" action="pages/search.php" method="GET">
                <div class="form-field">
                    <label>Destinasi</label>
                    <input type="text" name="kota" placeholder="Kota atau nama hotel" required>
                </div>
                <div class="form-field">
                    <label>Check-in</label>
                    <input type="date" name="checkin" id="checkin" required>
                </div>
                <div class="form-field">
                    <label>Check-out</label>
                    <input type="date" name="checkout" id="checkout" required>
                </div>
                <div class="form-field">
                    <label>Tamu</label>
                    <select name="guests">
                        <option value="1">1 Kamar, 1 Tamu</option>
                        <option value="2" selected>1 Kamar, 2 Tamu</option>
                        <option value="4">2 Kamar, 4 Tamu</option>
                        <option value="6">3 Kamar, 6 Tamu</option>
                    </select>
                </div>
                <button type="submit" class="search-btn">Cari Hotel</button>
            </form>
        </div>
    </div>

    <!-- Hotels Section -->
    <section id="hotels">
        <div class="container">
            <div class="section-header">
                <h2>Hotel Populer</h2>
                <p>Pilihan terbaik untuk menginap yang nyaman dan berkesan</p>
            </div>

            <div class="hotel-grid">
                <?php 
                $colors = [
                    'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                    'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                    'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                    'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
                    'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
                    'linear-gradient(135deg, #30cfd0 0%, #330867 100%)',
                    'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
                    'linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%)'
                ];
                $color_index = 0;
                
                while ($hotel = mysqli_fetch_assoc($hotels_result)): 
                    $fasilitas = explode(',', $hotel['fasilitas']);
                    $fasilitas_display = array_slice($fasilitas, 0, 4);
                ?>
                <div class="hotel-card" onclick="window.location.href='pages/hotel_detail.php?id=<?php echo $hotel['id_hotel']; ?>'">
                    <div class="hotel-image" style="background: <?php echo $colors[$color_index % count($colors)]; ?>">
                        <div class="hotel-badge">⭐ <?php echo $hotel['rating']; ?></div>
                    </div>
                    <div class="hotel-content">
                        <h3 class="hotel-title"><?php echo $hotel['nama']; ?></h3>
                        <div class="hotel-location">📍 <?php echo $hotel['alamat']; ?></div>
                        <div class="hotel-facilities">
                            <?php foreach ($fasilitas_display as $fasilitas_item): ?>
                                <span class="facility-badge"><?php echo trim($fasilitas_item); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="hotel-footer">
                            <div class="hotel-price">
                                <span class="price-label">Mulai dari</span>
                                <span class="price-value"><?php echo isset($hotel['min_price']) ? formatRupiah($hotel['min_price']) : '-'; ?></span>
                            </div>
                            <button class="book-btn">Lihat Kamar</button>
                        </div>
                    </div>
                </div>
                <?php 
                    $color_index++;
                endwhile; 
                ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="section-header">
                <h2>Mengapa Memilih <?php echo SITE_NAME; ?>?</h2>
                <p>Kemudahan dan kenyamanan dalam setiap booking</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h3>Harga Terbaik</h3>
                    <p>Kami jamin harga hotel termurah dengan kualitas terbaik untuk liburan Anda</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3>Booking Cepat</h3>
                    <p>Proses booking yang mudah dan cepat hanya dalam hitungan menit</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Pembayaran Aman</h3>
                    <p>Sistem pembayaran yang aman dan terpercaya dengan berbagai metode</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3>Pilihan Lengkap</h3>
                    <p>Ribuan hotel di seluruh Indonesia dengan berbagai kategori dan harga</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script>
        // Set minimum date
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('checkin').min = today;
        document.getElementById('checkout').min = today;

        document.getElementById('checkin').addEventListener('change', function() {
            const checkinDate = new Date(this.value);
            checkinDate.setDate(checkinDate.getDate() + 1);
            document.getElementById('checkout').min = checkinDate.toISOString().split('T')[0];
        });
    </script>
</body>
</html>
