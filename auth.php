<?php
session_start();
require_once 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$sukses = "";

// Proses Registrasi
if (isset($_POST['register'])) {
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($nama) || empty($email) || empty($password)) {$error = "Semua kolom registrasi wajib diisi.";
    } elseif (strlen($password) < 6) {$error = "Password minimal harus 6 karakter.";
    } else {
        $cek =$conn->prepare("SELECT id FROM users WHERE nama = ?");
        $cek->bind_param("s", $nama);
        $cek->execute();$cek->store_result();

        if ($cek->num_rows > 0) {$error = "Username sudah terdaftar, gunakan nama lain.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt =$conn->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nama, $email,$hash);

            if ($stmt->execute()) {$sukses = "Registrasi berhasil! Silakan login menggunakan akun baru Anda.";
            } else {
                $error = "Gagal mendaftarkan akun.";
            }
            $stmt->close();
        }
        $cek->close();
    }
}

// Proses Login
if (isset($_POST['login'])) {
    $nama     = trim($_POST['nama'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($nama) || empty($password)) {$error = "Username dan password wajib diisi.";
    } else {
        $stmt =$conn->prepare("SELECT id, nama, email, password FROM users WHERE nama = ?");
        $stmt->bind_param("s", $nama);$stmt->execute();
        $result =$stmt->get_result();

        if ($row =$result->fetch_assoc()) {
            if (password_verify($password,$row['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['nama']    = $row['nama'];
                $_SESSION['email']   = $row['email'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Password yang Anda masukkan salah.";
            }
        } else {
            $error = "Akun asisten tidak ditemukan.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autentikasi Asisten - SIM-LAB</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header id="main-header">
        <div class="brand">
            <img src="assets/logo.jpg" alt="Logo SIM-LAB Unila" width="44" height="44">
            <div>
                <h1>SIM-LAB</h1>
                <p><?= NAMA_LAB ?></p>
            </div>
        </div>
        <nav>
            <ul>
                <li><a href="https://www.unila.ac.id" target="_blank">Portal Unila</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($sukses)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($sukses) ?></div>
        <?php endif; ?>

        <section class="auth-grid">
            <article class="card">
                <h2>Login Asisten Lab</h2>
                <form action="auth.php" method="POST">
                    <fieldset>
                        <legend>Masuk ke Sistem SIM-LAB</legend>
                        <div class="form-group">
                            <label for="login-nama">Username Asisten</label>
                            <input type="text" id="login-nama" name="nama" placeholder="Masukkan username" required>
                        </div>
                        <div class="form-group">
                            <label for="login-pass">Password</label>
                            <input type="password" id="login-pass" name="password" placeholder="Minimal 6 karakter" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary">Masuk</button>
                    </fieldset>
                </form>
            </article>

            <article class="card">
                <h2>Registrasi Asisten Baru</h2>
                <form action="auth.php" method="POST">
                    <fieldset>
                        <legend>Buat Akun Asisten</legend>
                        <div class="form-group">
                            <label for="reg-nama">Username (Unik)</label>
                            <input type="text" id="reg-nama" name="nama" placeholder="Contoh: intan_aslab" required>
                        </div>
                        <div class="form-group">
                            <label for="reg-email">Email</label>
                            <input type="email" id="reg-email" name="email" placeholder="nama@students.unila.ac.id" required>
                        </div>
                        <div class="form-group">
                            <label for="reg-pass">Password</label>
                            <input type="password" id="reg-pass" name="password" minlength="6" placeholder="Minimal 6 karakter" required>
                        </div>
                        <button type="submit" name="register" class="btn btn-secondary">Daftar Akun</button>
                    </fieldset>
                </form>
            </article>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 <?= NAMA_LAB ?> | SIM-LAB</p>
    </footer>
</body>
</html>