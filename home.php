<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BARBERSHOP R4 - BARBERSHOP R4</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <header>
    <nav>
        <div class="logo">✂️ BARBERSHOP R4</div>

        <ul class="nav-links">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#services">Layanan</a></li>
            <li><a href="#booking">Boking</a></li>
            <li><a href="#contact">Kontak</a></li>
            <li><a href="logout.php" class="logout-btn">Logout</a></li>
        </ul>

        <div class="barbershopr4">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </nav>
</header>
    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>BARBERSHOP R4</h1>
            <p>Duduk anteng pulang ganteng</p>
            <a href="#booking" class="cta-button">Boking Sekarang</a>
        </div>
    </section>

    <!-- Services -->
    <section id="services" class="services">
        <div class="container">
            <h2>Layanan Kami</h2>
            <div class="services-grid">
                <div class="service-card" data-price="50000">
                    <div class="service-icon">
                        <i class="fas fa-cut"></i>
                    </div>
                    <h3>LOW</h3>
                    <div class="price">Rp 10.000</div>
                    <p>Hanya potong rambut tidak kramas.</p>
                </div>
                <div class="service-card" data-price="70000">
                    <div class="service-icon">
                        <i class="fas fa-scissors"></i>
                    </div>
                    <h3>MID</h3>
                    <div class="price">Rp 15.000</div>
                    <p>Potong rambut dan kramas.</p>
                </div>
                <div class="service-card" data-price="40000">
                    <div class="service-icon">
                        <i class="fas fa-spa"></i>
                    </div>
                    <h3>HIGH</h3>
                    <div class="price">Rp 20.000</div>
                    <p>Potong rambut, kramas dan vitamin.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking -->
    <section id="booking" class="booking">
        <div class="container">
            <h2>Pemesanan</h2>
            <div class="booking-grid">
                <div class="booking-info">
                    <h3>Tersedia Hari Ini</h3>
                    <p>📅 Buka: 09:00 - 21:00</p>
                    <p>⏰ Rata-rata tunggu: 15 menit</p>
                    <div class="whatsapp">
                        <p>WhatsApp: <a href="https://wa.me/62895358364354" target="_blank">0895-3583-64354</a></p>
                    </div>
                </div>
		<form class="booking-form" id="bookingForm" action="simpan.php" method="POST">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="form-group">
                        <label>Nomor HP</label>
                        <input type="tel" id="phone" name="phone" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="form-group">
                        <label>Layanan</label>
                        <select id="layanan" name="layanan" required>
                            <option value="">Pilih layanan</option>
                            <option value="LOW" data-price="10000">LOW - Rp 10.000</option>
                            <option value="MID" data-price="15000">MID - Rp 15.000</option>
                            <option value="HIGH" data-price="20000">HIGH - Rp 20.000</option>
                        </select>
                    </div>
                    <div class="qris-section">
                        <div class="qris-container" id="qrisContainer" style="display: none;">
                            <img src="qris2.jpeg" alt="QRIS" class="qris-image">
                            <p id="totalHarga">Total: Rp 0</p>
                            <button type="submit" class="book-btn" id="confirpayment">
    				✅ Pembayaran Selesai
			    </button>
                        </div>
                        <button type="button" class="book-btn" id="bayarBtn">Bayar dengan QRIS</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact">
        <div class="container">
            <h2>Informasi Kontak</h2>
            <div class="contact-info">
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3>Telepon</h3>
                    <p><a href="https://wa.me/62895358364354" target="_blank">0895-3583-64354</a></p>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Jam Buka</h3>
                    <p>Senin - Minggu<br>09:00 - 21:00</p>
                </div>
                  <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Alamat</h3>
                    <p><a href="https://maps.app.goo.gl/NWTuBxzBkkNTkQLx7" target="_blank">Jl. Kebon Pisang<br>Kesugihan</a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="social-links">
                <a href="https://www.facebook.com/rais.rais.931085" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/raka_7704/" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://www.youtube.com/@RaisR4"><i class="fab fa-youtube"></i></a>
                <a href="https://www.tiktok.com/@rakainsanulsukma" target="_blank"><i class="fab fa-tiktok"></i></a>
            </div>
            <p>&copy; 2025 Barbershop R4.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
