<?php
session_start();

// Jika pengguna sudah login, arahkan ke halaman utama
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: index.php");
    exit;
}

// Sertakan file koneksi database
// File ini mendefinisikan variabel $koneksi
require_once 'koneksi.php';

// Definisikan variabel dan inisialisasi dengan nilai kosong
$username = $password = $confirm_password = $email = "";
$username_err = $password_err = $confirm_password_err = $email_err = "";
$login_err = "";
$register_success = "";
$error_message = "";

// === INISIALISASI VARIABEL UNTUK REGISTRASI SAAT PERTAMA KALI HALAMAN DIBUKA ===
$reg_username = "";
$reg_email = "";
$reg_password = "";
$reg_confirm_password = "";


// Cek apakah form login disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login_submit'])) {

    // Validasi form login
    if (empty(trim($_POST["username"])) || empty(trim($_POST["password"]))) {
        $login_err = "Mohon masukkan username dan password.";
    } else {
        // Jika form tidak kosong, lanjutkan proses login
        $username = trim($_POST["username"]);
        $password = trim($_POST["password"]);

        // === INI ADALAH PERUBAHAN UNTUK LOGIN 'USER' SAJA ===
        $sql = "SELECT id, username, email, password, role FROM users WHERE username = ? AND role = 'user'";

        // PERBAIKAN: Menggunakan $koneksi, bukan $conn
        if ($stmt = mysqli_prepare($koneksi, $sql)) {
            // PERBAIKAN BUG: Seharusnya bind $username, bukan $param_username
            mysqli_stmt_bind_param($stmt, "s", $username);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);

                if (mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $id, $username_db, $email_db, $hashed_password, $role);
                    if (mysqli_stmt_fetch($stmt)) {
                        if (password_verify($password, $hashed_password)) {
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username_db;
                            $_SESSION["email"] = $email_db;
                            $_SESSION["role"] = $role;

                            header("location: index.php");
                            exit;
                        } else {
                            $login_err = "Password yang Anda masukkan salah.";
                        }
                    }
                } else {
                    $login_err = "Username tidak ditemukan.";
                }
            } else {
                // PERBAIKAN: Menggunakan $koneksi, bukan $conn
                error_log("Error executing login query: " . mysqli_error($koneksi));
                $login_err = "Terjadi kesalahan saat mengeksekusi query. Silakan coba lagi nanti.";
            }
            mysqli_stmt_close($stmt);
        } else {
            // PERBAIKAN: Menggunakan $koneksi, bukan $conn
            error_log("Error preparing login query: " . mysqli_error($koneksi));
            $login_err = "Terjadi kesalahan saat menyiapkan query. Silakan coba lagi nanti.";
        }
    }
}

// Cek apakah form registrasi disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register_submit'])) {
    $reg_username = trim($_POST["reg_username"]);
    $reg_email = trim($_POST["reg_email"]);
    $reg_password = trim($_POST["reg_password"]);
    $reg_confirm_password = trim($_POST["reg_confirm_password"]);

    // Validasi Username
    if (empty($reg_username)) {
        $username_err = "Mohon masukkan username.";
    } else {
        $sql = "SELECT id FROM users WHERE username = ?";
        // PERBAIKAN: Menggunakan $koneksi, bukan $conn
        if ($stmt = mysqli_prepare($koneksi, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            $param_username = $reg_username;
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    $username_err = "Username ini sudah terdaftar.";
                }
            } else {
                // PERBAIKAN: Menggunakan $koneksi, bukan $conn
                error_log("Error executing username check query: " . mysqli_error($koneksi));
                $error_message = "Terjadi kesalahan saat memeriksa username.";
            }
            mysqli_stmt_close($stmt);
        } else {
            // PERBAIKAN: Menggunakan $koneksi, bukan $conn
            error_log("Error preparing username check query: " . mysqli_error($koneksi));
            $error_message = "Terjadi kesalahan saat menyiapkan query.";
        }
    }

    // Validasi Email
    if (empty($reg_email)) {
        $email_err = "Mohon masukkan alamat email.";
    } elseif (!filter_var($reg_email, FILTER_VALIDATE_EMAIL)) {
        $email_err = "Format email tidak valid.";
    } else {
        $sql = "SELECT id FROM users WHERE email = ?";
        // PERBAIKAN: Menggunakan $koneksi, bukan $conn
        if ($stmt = mysqli_prepare($koneksi, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = $reg_email;
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    $email_err = "Alamat email ini sudah terdaftar.";
                }
            } else {
                // PERBAIKAN: Menggunakan $koneksi, bukan $conn
                error_log("Error executing email check query: " . mysqli_error($koneksi));
                $error_message = "Terjadi kesalahan saat memeriksa email.";
            }
            mysqli_stmt_close($stmt);
        } else {
            // PERBAIKAN: Menggunakan $koneksi, bukan $conn
            error_log("Error preparing email check query: " . mysqli_error($koneksi));
            $error_message = "Terjadi kesalahan saat menyiapkan query.";
        }
    }

    // Validasi Password
    if (empty($reg_password)) {
        $password_err = "Mohon masukkan password.";
    } elseif (strlen($reg_password) < 6) {
        $password_err = "Password harus memiliki setidaknya 6 karakter.";
    }

    // Validasi Konfirmasi Password
    if (empty($reg_confirm_password)) {
        $confirm_password_err = "Mohon konfirmasi password.";
    } else {
        if (empty($password_err) && ($reg_password != $reg_confirm_password)) {
            $confirm_password_err = "Password tidak cocok.";
        }
    }

    // Cek input error sebelum memasukkan ke database
    if (empty($username_err) && empty($email_err) && empty($password_err) && empty($confirm_password_err) && empty($error_message)) {
        $sql = "INSERT INTO users (username, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())";

        // PERBAIKAN: Menggunakan $koneksi, bukan $conn
        if ($stmt = mysqli_prepare($koneksi, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssss", $param_username, $param_email, $param_password, $param_role);

            // Set parameter
            $param_username = $reg_username;
            $param_email = $reg_email;
            $param_password = password_hash($reg_password, PASSWORD_DEFAULT);
            $param_role = "user";

            if (mysqli_stmt_execute($stmt)) {
                $register_success = "Pendaftaran berhasil! Silakan login.";
                $reg_username = $reg_email = $reg_password = $reg_confirm_password = "";
                $username_err = $password_err = $confirm_password_err = $email_err = "";
            } else {
                // PERBAIKAN: Menggunakan $koneksi, bukan $conn
                error_log("Error executing registration query: " . mysqli_error($koneksi));
                $error_message = "Ada yang salah saat mendaftar. Silakan coba lagi nanti.";
            }
            // Tutup pernyataan
            mysqli_stmt_close($stmt);
        } else {
            // PERBAIKAN: Menggunakan $koneksi, bukan $conn
            error_log("Error preparing registration query: " . mysqli_error($koneksi));
            $error_message = "Terjadi kesalahan saat menyiapkan query registrasi.";
        }
    }
}

// PERBAIKAN: Menggunakan $koneksi, bukan $conn
if (isset($koneksi) && $koneksi) {
    mysqli_close($koneksi);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            display: flex;
            width: 90%;
            max-width: 1000px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .left-side {
            background-image: url('https://placehold.co/600x800/4a90e2/ffffff?text=Digital+Canvas');
            /* Placeholder, ganti dengan img/background.png Anda */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            overflow: hidden;
            color: white;
            padding: 40px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-start;
        }

        .left-side::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.3);
            z-index: 1;
        }

        .left-side .logo,
        .left-side .welcome-section,
        .left-side .social-icons {
            position: relative;
            z-index: 2;
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 1.5em;
            font-weight: 700;
        }

        .logo i {
            margin-right: 10px;
            font-size: 1.2em;
        }

        .welcome-section {
            text-align: left;
            margin-top: 50px;
        }

        .welcome-section h1 {
            font-size: 2.8em;
            margin-bottom: 10px;
        }

        .welcome-section p {
            font-size: 1.2em;
            margin-bottom: 5px;
        }

        .sub-text {
            font-size: 0.9em;
            opacity: 0.8;
            line-height: 1.5;
        }

        .social-icons {
            margin-top: 50px;
            display: flex;
            gap: 15px;
        }

        .social-icons a {
            color: white;
            font-size: 1.5em;
            transition: transform 0.3s ease;
        }

        .social-icons a:hover {
            transform: translateY(-5px);
        }

        .right-side {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .right-side h2 {
            font-size: 2em;
            color: #333;
            margin-bottom: 30px;
        }

        .login-form {
            width: 100%;
            max-width: 350px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: calc(100% - 40px);
            padding: 12px 15px 12px 40px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            color: #333;
            transition: border-color 0.3s ease;
        }

        .input-wrapper input::placeholder {
            color: #aaa;
        }

        .input-wrapper input:focus {
            border-color: #4a90e2;
            /* WARNA BIRU PRIMER */
            outline: none;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 1.1em;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 0.9em;
        }

        .remember-me {
            display: flex;
            align-items: center;
            color: #555;
        }

        .remember-me input[type="checkbox"] {
            margin-right: 8px;
            accent-color: #4a90e2;
            /* WARNA BIRU PRIMER */
        }

        .forgot-password {
            color: #4a90e2;
            /* WARNA BIRU PRIMER */
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .sign-in-button {
            width: 100%;
            padding: 15px;
            background-color: #4a90e2;
            /* WARNA BIRU PRIMER */
            background-image: linear-gradient(to right, #4a90e2 0%, #357abd 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .sign-in-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .signup-link {
            margin-top: 25px;
            font-size: 0.9em;
            color: #555;
        }

        .signup-link a {
            color: #4a90e2;
            /* WARNA BIRU PRIMER */
            text-decoration: none;
            font-weight: 600;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        /* Message Boxes */
        .message-box {
            padding: 10px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            width: 100%;
            max-width: 350px;
            box-sizing: border-box;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .help-block {
            color: red;
            font-size: 0.9em;
            margin-top: 5px;
            display: block;
            text-align: left;
        }

        .tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
            width: 100%;
            max-width: 350px;
        }

        .tab-button {
            background-color: #eee;
            border: 1px solid #ccc;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 8px 8px 0 0;
            margin: 0 5px;
            font-weight: bold;
            color: #555;
            flex-grow: 1;
            text-align: center;
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }

        .tab-button.active {
            background-color: #4a90e2;
            /* WARNA BIRU PRIMER */
            color: white;
            border-color: #4a90e2;
            /* WARNA BIRU PRIMER */
        }

        .tab-content {
            display: none;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .tab-content.active {
            display: flex;
        }

        /* Responsiveness */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                width: 95%;
            }

            .left-side {
                padding: 30px;
                text-align: center;
                align-items: center;
            }

            .right-side {
                padding: 30px;
            }

            .social-icons {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .left-side {
                padding: 20px;
            }

            .right-side {
                padding: 20px;
            }

            .welcome-section h1 {
                font-size: 2em;
            }

            .welcome-section p {
                font-size: 1em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-side">
            <div class="logo">
                Digital Canvas
            </div>
            <div class="welcome-section">
                <h1>Selamat Datang!</h1>
                <p>Silakan login untuk mengelola portofolio dan permintaan klien.</p>
                <span class="sub-text">"Mendesain Masa Depan Digital Bisnis Anda."</span>
            </div>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-google"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>

        <div class="right-side">
            <div class="tabs">
                <button class="tab-button active" onclick="openTab(event, 'Login')">Login</button>
                <button class="tab-button" onclick="openTab(event, 'Register')">Register</button>
            </div>

            <div id="Login" class="tab-content active">
                <?php if (!empty($login_err)): ?>
                    <div class="message-box error-message"><?php echo $login_err; ?></div>
                <?php endif; ?>
                <?php if (!empty($register_success)): ?>
                    <div class="message-box success-message"><?php echo $register_success; ?></div>
                <?php endif; ?>
                <form class="login-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user"></i>
                            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password" required>
                        </div>
                    </div>
                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox"> Remember me
                        </label>
                        <a href="#" class="forgot-password">Lupa password?</a>
                    </div>
                    <div class="form-group">
                        <input type="submit" name="login_submit" class="sign-in-button" value="Login">
                    </div>
                </form>
            </div>

            <div id="Register" class="tab-content">
                <?php if (!empty($error_message)): ?>
                    <div class="message-box error-message"><?php echo $error_message; ?></div>
                <?php endif; ?>
                <form class="login-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <input type="hidden" name="register_submit" value="1">
                    <div class="form-group">
                        <label for="reg_username">Username:</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user"></i>
                            <input type="text" id="reg_username" name="reg_username" value="<?php echo htmlspecialchars($reg_username); ?>" required>
                        </div>
                        <span class="help-block"><?php echo $username_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="reg_email">Email:</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="reg_email" name="reg_email" value="<?php echo htmlspecialchars($reg_email); ?>" required>
                        </div>
                        <span class="help-block"><?php echo $email_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="reg_password">Password:</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="reg_password" name="reg_password" required>
                        </div>
                        <span class="help-block"><?php echo $password_err; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="reg_confirm_password">Konfirmasi Password:</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="reg_confirm_password" name="reg_confirm_password" required>
                        </div>
                        <span class="help-block"><?php echo $confirm_password_err; ?></span>
                    </div>
                    <div class="form-group">
                        <input type="submit" class="sign-in-button" value="Register">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tab-button");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "flex";
            if (evt) {
                evt.currentTarget.className += " active";
            } else {
                if (tabName === 'Register') {
                    document.querySelector(".tab-button:nth-child(2)").classList.add("active");
                } else if (tabName === 'Login') {
                    document.querySelector(".tab-button:nth-child(1)").classList.add("active");
                }
            }
        }

        window.onload = function() {
            <?php if (!empty($username_err) || !empty($email_err) || !empty($password_err) || !empty($confirm_password_err) || (isset($_POST['register_submit']) && !empty($error_message))): ?>
                openTab(null, 'Register');
            <?php elseif (!empty($register_success)): ?>
                openTab(null, 'Login');
            <?php else: ?>
                openTab(null, 'Login');
            <?php endif; ?>
        };
    </script>
</body>
</html>