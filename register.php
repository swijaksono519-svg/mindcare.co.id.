<?php
include 'database.php';

// Logika Register
if(isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = 'pasien';

    // Cek apakah email sudah ada?
    $cek_email = mysqli_query($conn, "SELECT email FROM users WHERE email='$email'");
    if(mysqli_num_rows($cek_email) > 0){
        $error = "Email sudah terdaftar! Silakan login.";
    } else {
        // Masukkan data ke database
        $insert = mysqli_query($conn, "INSERT INTO users (nama_lengkap, email, password, role) VALUES ('$nama', '$email', '$password', '$role')");
        
        if($insert){
            echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='login.php';</script>";
        } else {
            $error = "Gagal mendaftar: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - MindCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-mode">

    <div class="login-container" style="text-align:center; width: 100%; max-width: 400px;">
        
        <div style="font-size: 60px; margin-bottom: 10px; filter: drop-shadow(0 5px 10px rgba(0,0,0,0.1));">
            👋
        </div>

        <h1 style="color: #0F172A; font-size: 28px; margin-bottom: 5px;">Buat Akun Baru</h1>
        <p class="subtitle" style="margin-bottom: 25px;">Mulai perjalanan kesehatan mentalmu disini.</p>

        <?php if(isset($error)) { ?>
            <div style="background: #FEE2E2; color: #DC2626; padding: 10px; border-radius: 10px; font-size: 13px; font-weight: bold; margin-bottom: 20px;">
                ⚠️ <?= $error; ?>
            </div>
        <?php } ?>

        <form action="" method="POST">
            <div style="text-align: left; margin-bottom: 5px; font-weight: bold; font-size: 13px; color: #555; margin-left: 5px;">Nama Lengkap</div>
            <input type="text" name="nama" placeholder="Contoh: Budi Santoso" required style="margin-top:0;">

            <div style="text-align: left; margin-bottom: 5px; font-weight: bold; font-size: 13px; color: #555; margin-left: 5px;">Email</div>
            <input type="email" name="email" placeholder="contoh@email.com" required style="margin-top:0;">
            
            <div style="text-align: left; margin-bottom: 5px; font-weight: bold; font-size: 13px; color: #555; margin-left: 5px;">Password</div>
            <input type="password" name="password" placeholder="Minimal 6 karakter" required style="margin-top:0;">
            
            <button type="submit" name="register" style="margin-top: 15px; box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);">
                DAFTAR SEKARANG ✨
            </button>
        </form>

        <div class="login-footer">
            Sudah punya akun? <a href="login.php">Login disini</a>
        </div>
    </div>

</body>
</html>