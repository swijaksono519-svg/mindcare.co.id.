<?php
session_start();
include 'database.php';

// Logika Login
if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Cek kecocokan data user
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
    
    if(mysqli_num_rows($query) > 0){
        $data = mysqli_fetch_assoc($query); // Ambil data lengkap user
        
        // Simpan sesi
        $_SESSION['user'] = $email;
        $_SESSION['role'] = $data['role'];  // Penting untuk fitur Admin
        $_SESSION['nama'] = $data['nama_lengkap'];

        // Cek Role: Lempar ke halaman yang sesuai
        if($data['role'] == 'admin'){
            header("Location: admin.php"); // Jika Admin
        } else {
            header("Location: index.php"); // Jika Pasien Biasa
        }
    } else {
        $error = "Email atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MindCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-mode">

    <div class="login-container" style="text-align:center; width: 100%; max-width: 400px;">
        
        <div style="font-size: 65px; margin-bottom: 10px; filter: drop-shadow(0 5px 10px rgba(0,0,0,0.1));">
            👩‍⚕️
        </div>

        <h1 style="color: #0F172A; font-size: 28px; margin-bottom: 5px;">Selamat Datang!</h1>
        <p class="subtitle" style="margin-bottom: 30px;">Masuk untuk konsultasi dengan kami.</p>

        <?php if(isset($error)) { ?>
            <div style="background: #FEE2E2; color: #DC2626; padding: 10px; border-radius: 10px; font-size: 13px; font-weight: bold; margin-bottom: 20px;">
                ⚠️ <?= $error; ?>
            </div>
        <?php } ?>

        <form action="" method="POST">
            <div style="text-align: left; margin-bottom: 5px; font-weight: bold; font-size: 13px; color: #555; margin-left: 5px;">Email Address</div>
            <input type="email" name="email" placeholder="contoh: el@gmail.com" required style="margin-top:0;">
            
            <div style="text-align: left; margin-bottom: 5px; font-weight: bold; font-size: 13px; color: #555; margin-left: 5px;">Password</div>
            <input type="password" name="password" placeholder="••••••••" required style="margin-top:0;">
            
            <button type="submit" name="login" style="margin-top: 15px; box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);">
                MASUK SEKARANG 🚀
            </button>
        </form>

        <div class="login-footer">
            Belum punya akun? <a href="register.php">Daftar disini</a>
        </div>
    </div>

</body>
</html>