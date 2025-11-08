<?php
session_start(); // HARUS DIPALING ATAS

// 1. Hubungkan ke database Anda
include 'koneksi.php';

/* 2. Buat Query untuk mengambil data portofolio.
 - Mengambil 'p.judul' dan 'p.kategori' sesuai database
*/
// INI ADALAH QUERY YANG SUDAH DIPERBAIKI (DIKETIK ULANG & DIRAPIKAN)
$sql = "SELECT 
            p.judul, 
            p.kategori, 
            gp.url_gambar 
        FROM 
            proyek p
        JOIN 
            gambar_proyek gp ON p.id_proyek = gp.id_proyek
        WHERE 
            gp.urutan = 1 
        ORDER BY 
            p.id_proyek DESC 
        LIMIT 3";

$result_proyek = $koneksi->query($sql);

if (!$result_proyek) {
    // Jika query gagal, tampilkan error
    echo "Error SQL: " . $koneksi->error;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jasa Desain Website Profesional | Digital Canvas</title>
    <link rel="stylesheet" href="style.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
</head>

<body>
    <header class="main-header">
        <div class="container header-content">
            <!-- ==== PERUBAHAN DI SINI ==== -->
            <div class="logo"><a href="index.php">Digital Canvas</a></div>
            <!-- ==== AKHIR PERUBAHAN ==== -->
            <nav class="main-nav">
                <a href="#layanan">Layanan</a>
                <a href="#portofolio">Portofolio</a>
                <a href="#proses">Proses Kerja</a>
                <a href="#kontak">Kontak</a>
            </nav>
            
            <?php if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                <!-- JIKA PENGGUNA SUDAH LOGIN -->
                <span style="margin-right: 15px; font-weight: 500; color: #333;">Halo, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</span>
                
                <!-- Tombol Tambah Proyek (HANYA UNTUK ADMIN) -->
                <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "admin"): ?>
                    <a href="tambah_proyek.php" class="btn btn-primary" style="margin-right: 10px; background-color: #f5a623; border-color: #f5a623; color: white;">Tambah Proyek</a>
                <?php endif; ?>
                
                <a href="logout.php" class="nav-link-login">Logout</a>

            <?php else: ?>
                <!-- JIKA PENGGUNA BELUM LOGIN -->
                <a href="login.php" class="nav-link-login">Login Klien</a>
            <?php endif; ?>

        </div>
    </header>

    <section class="hero-section">
        <div class="container hero-content">
            <div class="hero-text">
                <h1>Mendesain Masa Depan Digital Bisnis Anda.</h1>
                <p>
                    Kami menciptakan website yang bukan hanya indah, tetapi juga
                    didukung strategi UX/UI untuk konversi maksimal.
                </p>
                <a href="inquiry.php" class="btn btn-cta">Mulai Konsultasi Gratis</a>
            </div>
            
            <div class="hero-mockup">
                <!-- Pastikan path 'img/9.png' ini benar -->
                <img src="img/9.png" alt="Contoh Desain Website Digital Canvas">
            </div>
            
        </div>
    </section>

    <section id="layanan" class="service-section">
        <div class="container">
            <h2>Apa yang Kami Tawarkan?</h2>
            <div class="service-grid">
                <div class="service-card">
                    <h3>Desain UI/UX</h3>
                    <p>
                        Menciptakan antarmuka yang intuitif dan pengalaman pengguna yang
                        luar biasa.
                    </p>
                </div>
                <div class="service-card">
                    <h3>Pengembangan Front-End</h3>
                    <p>Mengubah desain statis menjadi website responsif dan cepat.</p>
                </div>
                <div class="service-card">
                    <h3>Integrasi E-commerce</h3>
                    <p>
                        Solusi toko online dengan sistem pembayaran dan manajemen
                        inventori yang terintegrasi.
                    </p>
                </div>
                <div class="service-card">
                    <h3>Perawatan Website</h3>
                    <p>
                        Pemeliharaan rutin, keamanan, dan pembaruan konten website Anda.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="portofolio" class="portfolio-section">
        <div class="container">
            <h2>Karya Kami yang Berbicara</h2>
            <div class="portfolio-grid">

                <!-- ==== PERUBAHAN DI SINI: URL DIGANTI KE PATH LOKAL ==== -->

                <!-- Contoh Card 1 -->
                <div class="portfolio-card">
                    <!-- Ganti 'img/portfolio-1.jpg' dengan path gambar Anda -->
                    <div class="project-image" style="background-image: url('img/toko online.png'); background-size: cover; background-position: center;">
                    </div>
                    <span class="project-tag">E-commerce</span>
                    <h4>Website Toko Online</h4>
                </div>

                <!-- Contoh Card 2 -->
                <div class="portfolio-card">
                    <!-- Ganti 'img/portfolio-2.jpg' dengan path gambar Anda -->
                    <div class="project-image" style="background-image: url('img/edukasi.jpg'); background-size: cover; background-position: center;">
                    </div>
                    <span class="project-tag">Education</span>
                    <h4>Website Edukasi</h4>
                </div>

                <!-- Contoh Card 3 -->
                <div class="portfolio-card">
                    <!-- Ganti 'img/portfolio-3.jpg' dengan path gambar Anda -->
                    <div class="project-image" style="background-image: url('img/games.jpeg'); background-size: cover; background-position: center;">
                    </div>
                    <span class="project-tag">Landing Page</span>
                    <h4>Website Games</h4>
                </div>

                <!-- ==== AKHIR DARI PERUBAHAN ==== -->
                
                <?php
                /*
                // 3. Cek apakah query berhasil dan ada datanya
                if ($result_proyek && $result_proyek->num_rows > 0) {
                    
                    // 4. Loop melalui setiap baris data proyek
                    while ($row = $result_proyek->fetch_assoc()) {
                        
                        // Ambil data yang sudah benar (judul, kategori)
                        $judul_proyek = htmlspecialchars($row['judul']);
                        $kategori = htmlspecialchars($row['kategori']);
                        $url_gambar = htmlspecialchars($row['url_gambar']);

                        // 5. Tampilkan struktur HTML untuk setiap card portofolio
                        echo '<div class="portfolio-card">';
                        
                        echo '  <div class="project-image" style="background-image: url(\'' . $url_gambar . '\'); background-size: cover; background-position: center;">';
                        echo '  </div>'; // Penutup .project-image
                        
                        echo '  <span class="project-tag">' . $kategori . '</span>';
                        echo '  <h4>' . $judul_proyek . '</h4>';
                        echo '</div>'; // Penutup .portfolio-card
                    }
                } else {
                    // Tampilkan pesan jika tidak ada portofolio di database
                    echo '<p style="text-align: center; grid-column: 1 / -1;">Belum ada portofolio yang ditambahkan.</p>';
                }
                */
                ?>

            </div>
        </div>
    </section>
    <section id="proses" class="process-section">
        <div class="container">
            <h2>Transparansi adalah Kunci</h2>
            <div class="process-flow">
                <div class="step">
                    <span class="step-number">1</span>
                    <h3>Konsultasi & Analisis</h3>
                    <p>Kami memahami tujuan bisnis dan audiens target Anda.</p>
                </div>
                <div class="arrow">→</div>
                <div class="step">
                    <span class="step-number">2</span>
                    <h3>Desain & Wireframe</h3>
                    <p>
                        Pembuatan sketsa struktur (wireframe) dan desain visual (mockup).
                    </p>
                </div>
                <div class="arrow">→</div>
                <div class="step">
                    <span class="step-number">3</span>
                    <h3>Pengembangan</h3>
                    <p>Mengubah desain menjadi kode fungsional dan responsif.</p>
                </div>
                <div class="arrow">→</div>
                <div class="step">
                    <span class="step-number">4</span>
                    <h3>Uji Coba & Launch</h3>
                    <p>Pengujian ketat dan peluncuran website Anda ke publik.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="main-footer">
        <div class="container footer-content">
            <div class="footer-col">
                <h4>Digital Canvas</h4>
                <p>Menciptakan solusi web yang mendorong pertumbuhan bisnis Anda.</p>
            </div>
            <div class="footer-col">
                <h4>Tautan Cepat</h4>
                <ul>
                    <li><a href="#layanan">Layanan</a></li>
                    <li><a href="#portofolio">Portofolio</a></li>
                    <li><a href="#proses">Proses Kerja</a></li>
                </ul>
            </div>
            <div id="kontak" class="footer-col">
                <h4>Kontak Kami</h4>
                <p>Email: info@digitalcanvas.com</p>
                <p>Telp: +62 812 XXXX XXXX</p>
            </div>
        </div>
        <div class="copyright">
            &copy; 2025 Digital Canvas. Semua Hak Cipta Dilindungi.
        </div>
    </footer>
    
    <?php
    // 6. Tutup koneksi database
    $koneksi->close();
    ?>
</body>
</html>