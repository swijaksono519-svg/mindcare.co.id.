<?php
session_start();
include 'database.php';

// Cek Login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$email_user = $_SESSION['user'];
$pesan = "";

// LOGIKA: Simpan Booking
if (isset($_POST['booking'])) {
    $id_dokter = $_POST['id_dokter'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];

    $query = "INSERT INTO bookings (email_user, id_dokter, tanggal, jam) VALUES ('$email_user', '$id_dokter', '$tanggal', '$jam')";
    
    if (mysqli_query($conn, $query)) {
        $pesan = "Jadwal berhasil dibooking! Menunggu konfirmasi dokter. 🩺";
    } else {
        $pesan = "Gagal booking: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konseling - MindCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .konseling-container { max-width: 600px; margin: 0 auto; }
        .card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 20px;}
        
        /* Input & Select Custom */
        select, input[type="date"], input[type="time"] {
            width: 100%; padding: 15px; margin-top: 10px; margin-bottom: 20px;
            border: 2px solid #FCE7F3; 
            border-radius: 15px; box-sizing: border-box;
            background: #FFF5F7;
            font-family: 'Nunito', sans-serif; font-size: 14px; color: #555;
        }
        select:focus, input:focus {
            outline: none; border-color: #EC4899; background: white;
        }
        
        /* Kartu Jadwal (Tiket) dengan Tema Pink-Blue */
        .ticket {
            border: 1px dashed #EC4899; /* Garis putus-putus Pink */
            background: linear-gradient(135deg, rgba(252, 231, 243, 0.5), rgba(219, 234, 254, 0.5)); /* Subtle gradient background */
            padding: 20px;
            border-radius: 15px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;
            transition: transform 0.2s;
        }
        .ticket:hover { transform: translateY(-3px); }

        .ticket-info { font-size: 14px; color: #555; }
        .ticket-info strong { color: #0F172A; font-size: 16px; display: block; margin-bottom: 5px; }
        
        /* Badge Status */
        .status { 
            font-size: 11px; padding: 5px 12px; border-radius: 20px; font-weight: 800; letter-spacing: 0.5px;
        }
        .status-pending { background: #FEF3C7; color: #D97706; }
        .status-ok { background: #CCFBF1; color: #0D9488; }
        .status-no { background: #FEE2E2; color: #DC2626; }
    </style>
</head>
<body>

<div class="konseling-container">
    <a href="index.php" style="text-decoration:none; color:#EC4899; font-weight:800; display:block; margin-bottom:20px;">← Kembali ke Dashboard</a>

    <h2>Konseling Online 🩺</h2>
    <p class="subtitle">Pilih dokter dan atur jadwal konsultasimu.</p>

    <?php if($pesan) { echo "<div style='background:linear-gradient(135deg, #FCE7F3 0%, #DBEAFE 100%); color:#EC4899; padding:15px; border-radius:15px; margin-bottom:20px; font-weight:bold; text-align:center;'>$pesan</div>"; } ?>

    <div class="card">
        <form action="" method="POST">
            <label style="font-weight:800; color:#555; font-size:14px;">Pilih Dokter:</label>
            <select name="id_dokter" required>
                <option value="">-- Pilih Dokter Spesialis --</option>
                <?php
                // Ambil daftar dokter
                $doctors = mysqli_query($conn, "SELECT * FROM doctors");
                while($doc = mysqli_fetch_assoc($doctors)) {
                    echo "<option value='".$doc['id']."'>".$doc['nama_dokter']." - ".$doc['spesialisasi']."</option>";
                }
                ?>
            </select>

            <label style="font-weight:800; color:#555; font-size:14px;">Tanggal Konsultasi:</label>
            <input type="date" name="tanggal" required>

            <label style="font-weight:800; color:#555; font-size:14px;">Jam:</label>
            <input type="time" name="jam" required>

            <button type="submit" name="booking" style="box-shadow: 0 10px 20px rgba(236, 72, 153, 0.3);">
                Booking Jadwal ✨
            </button>
        </form>
    </div>

    <h3 style="margin-top:40px; color:#0F172A;">Jadwal Saya</h3>
    
    <?php
    $query_tiket = "SELECT bookings.*, doctors.nama_dokter 
                    FROM bookings 
                    JOIN doctors ON bookings.id_dokter = doctors.id 
                    WHERE bookings.email_user='$email_user' 
                    ORDER BY bookings.tanggal DESC";
    
    $result_tiket = mysqli_query($conn, $query_tiket);

    if(mysqli_num_rows($result_tiket) > 0){
        while($row = mysqli_fetch_assoc($result_tiket)){
            // Tentukan warna badge status
            $st = $row['status'];
            $cls = 'status-pending';
            if($st == 'Disetujui') $cls = 'status-ok';
            if($st == 'Ditolak') $cls = 'status-no';

            echo "<div class='ticket'>";
            echo "<div class='ticket-info'>";
            echo "<strong>" . $row['nama_dokter'] . "</strong>";
            echo "📅 " . date('d M Y', strtotime($row['tanggal'])) . " &nbsp;|&nbsp; ⏰ " . $row['jam'];
            echo "</div>";
            echo "<div class='status $cls'>" . $st . "</div>";
            echo "</div>";
        }
    } else {
        echo "<div style='text-align:center; padding:30px; color:#aaa; border: 2px dashed #eee; border-radius:15px;'>
                Belum ada jadwal konsultasi.
              </div>";
    }
    ?>

</div>

</body>
</html>