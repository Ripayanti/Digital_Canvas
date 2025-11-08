<?php
session_start(); // HARUS DIPALING ATAS
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Formulir Konsultasi | Digital Canvas</title>
    <link rel="stylesheet" href="style.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
    <style>
        /* CSS Tambahan untuk Styling Formulir */
        body {
            /* Menambahkan background-color jika belum ada di style.css */
            background-color: #f0f2f5; 
        }
        .inquiry-container {
            max-width: 700px;
            margin: 50px auto;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            background-color: white;
            text-align: left;
        }
        .inquiry-container h2 {
            text-align: center;
            margin-bottom: 10px;
            color: #4a90e2;
        }
        .inquiry-container p {
            text-align: center;
            margin-bottom: 30px;
            color: #555;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 1em;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        .btn-submit {
            width: 100%;
            border: none;
            cursor: pointer;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <header class="main-header">
        <div class="container header-content">
            <div class="logo"><a href="index.php" style="text-decoration: none; color: inherit;">Digital Canvas</a></div>
            <nav class="main-nav">
                <a href="index.php#layanan">Layanan</a>
                <a href="index.php#portofolio">Portofolio</a>
                <a href="index.php#proses">Proses Kerja</a>
                <a href="index.php#kontak">Kontak</a>
            </nav>
            
            <?php if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                <!-- JIKA PENGGUNA SUDAH LOGIN -->
                <span style="margin-right: 15px; font-weight: 500; color: #333;">Halo, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</span>
                
                <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "admin"): ?>
                    <a href="tambah_proyek.php" class="btn btn-primary" style="margin-right: 10px; background-color: #f5a623; border-color: #f5a623; color: white;">Tambah Proyek</a>
                <?php endif; ?>
                
                <a href="logout.php" class="nav-link-login">Logout</a>

            <?php else: ?>
                <!-- JIKA PENGGUNA BELUM LOGIN -->
                <a href="login.php" class="nav-link-login">Login Klien</a>
                <!-- Tombol "Dapatkan Penawaran" dihapus dari halaman ini -->
            <?php endif; ?>
            </div>
    </header>

    <div class="inquiry-container">
        <h2>Mulai Konsultasi Anda</h2>
        <p>
            Jelaskan kebutuhan website Anda agar kami dapat memberikan estimasi
            terbaik.
        </p>

        <form action="proses_inquiry.php" method="POST">
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" required />
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required />
            </div>

            <div class="form-group">
                <label for="nomor_telp">Nomor Telepon (WhatsApp)</label>
                <input type="tel" id="nomor_telp" name="nomor_telp" />
            </div>

            <div class="form-group">
                <label for="jenis_website">Jenis Website yang Anda Butuhkan</label>
                <select id="jenis_website" name="jenis_website" required>
                    <option value="">-- Pilih Jenis Website --</option>
                    <option value="Profil Perusahaan">
                        Profil Perusahaan (Company Profile)
                    </option>
                    <option value="E-commerce">Toko Online (E-commerce)</option>
                    <option value="Landing Page">Landing Page Promosi</option>
                    <option value="Kustom">Aplikasi Web Kustom</option>
                </select>
            </div>

            <div class="form-group">
                <label for="budget">Target Anggaran (Budget Range)</label>
                <select id="budget" name="budget">
                    <option value="Tidak Disebutkan">-- Pilih Range Budget --</option>
                    <option value="< 5 Juta">Di bawah Rp 5.000.000</option>
                    <option value="5 - 15 Juta">Rp 5.000.000 - Rp 15.000.000</option>
                    <option value="15 - 30 Juta">Rp 15.000.000 - Rp 30.000.000</option>
                    <option value="> 30 Juta">Di atas Rp 30.000.000</option>
                </select>
            </div>

            <div class="form-group">
                <label for="deskripsi_tambahan">Deskripsi Detail Kebutuhan Anda</label>
                <textarea
                    id="deskripsi_tambahan"
                    name="deskripsi_tambahan"
                    placeholder="Contoh: Saya butuh toko online dengan fitur multi-vendor dan integrasi pengiriman otomatis."
                ></textarea>
            </div>

            <button type="submit" class="btn btn-cta btn-submit">
                Kirim Permintaan Konsultasi
            </button>
        </form>
    </div>

    <footer class="main-footer">
        <div class="copyright">
            &copy; 2025 Digital Canvas. Semua Hak Cipta Dilindungi.
        </div>
    </footer>
</body>
</html>