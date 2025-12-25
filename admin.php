<?php
session_start();
include 'database.php';

// Cek apakah yang masuk benar-benar ADMIN?
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// --- LOGIKA 1: Update Status Booking (Terima / Tolak) ---
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $aksi = $_GET['aksi'];
    
    // Fitur Baru: HAPUS DOKTER
    if ($aksi == 'hapus_dokter') {
        mysqli_query($conn, "DELETE FROM doctors WHERE id='$id'");
        echo "<script>alert('Dokter berhasil dihapus!'); window.location='admin.php';</script>";
        exit;
    }

    // Fitur Lama: Update Booking
    $status_baru = ($aksi == 'terima') ? 'Disetujui' : 'Ditolak';
    mysqli_query($conn, "UPDATE bookings SET status='$status_baru' WHERE id='$id'");
    header("Location: admin.php"); // Refresh halaman
}

// --- LOGIKA 2: Tambah Dokter Baru ---
if(isset($_POST['tambah_dokter'])){
    $nama = $_POST['nama'];
    $spes = $_POST['spesialisasi'];
    
    // Default rating kita kasih 5.0 biar bagus
    mysqli_query($conn, "INSERT INTO doctors (nama_dokter, spesialisasi, rating) VALUES ('$nama', '$spes', '5.0')");
    echo "<script>alert('Dokter berhasil ditambahkan!'); window.location='admin.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MindCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #f0f2f5; }
        .admin-container { max-width: 1000px; margin: 0 auto; }
        .header-admin { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        /* Tabel Custom */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        th { background: linear-gradient(135deg, #EC4899 0%, #3B82F6 100%); color: white; }
        /* Membulatkan sudut header tabel */
        th:first-child { border-top-left-radius: 10px; }
        th:last-child { border-top-right-radius: 10px; }
        
        tr:hover { background: #f9f9f9; }
        
        .badge { padding: 5px 10px; border-radius: 15px; font-size: 11px; font-weight: bold; }
        .badge-pending { background: #FEF3C7; color: #D97706; }
        .badge-ok { background: #CCFBF1; color: #0D9488; }
        .badge-no { background: #FEE2E2; color: #DC2626; }

        .btn-small { padding: 6px 12px; font-size: 12px; border-radius: 5px; text-decoration: none; color: white; display: inline-block; font-weight: bold; margin-right: 5px;}
        .btn-acc { background: #0D9488; }
        .btn-reject { background: #DC2626; }
        .btn-trash { background: #DC2626; } /* Warna merah modern untuk hapus */
        
        .card { margin-bottom: 30px; } /* Jarak antar kartu */
    </style>
</head>
<body>

<div class="admin-container">
    <div class="header-admin">
        <div>
            <h2 style="margin:0; color:#0F172A;">Dashboard Admin 👨‍💻</h2>
            <p class="subtitle" style="margin:0;">Kelola sistem MindCare</p>
        </div>
        <a href="logout.php" style="background:linear-gradient(135deg, #EC4899 0%, #3B82F6 100%); color:white; padding:10px 20px; border-radius:10px; text-decoration:none; font-weight:bold; box-shadow: 0 5px 15px rgba(236, 72, 153, 0.3);">Logout</a>
    </div>

    <div class="card">
        <h3>📅 Permintaan Konseling Masuk</h3>
        <table>
            <thead>
                <tr>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Jadwal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT bookings.*, users.nama_lengkap, doctors.nama_dokter 
                          FROM bookings 
                          JOIN users ON bookings.email_user = users.email 
                          JOIN doctors ON bookings.id_dokter = doctors.id 
                          ORDER BY bookings.id DESC";
                $result = mysqli_query($conn, $query);

                if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                        $status_class = 'badge-pending';
                        if($row['status']=='Disetujui') $status_class = 'badge-ok';
                        if($row['status']=='Ditolak') $status_class = 'badge-no';
                ?>
                <tr>
                    <td data-label="Pasien">
                        <strong><?= $row['nama_lengkap']; ?></strong><br>
                        <small style="color:#888"><?= $row['email_user']; ?></small>
                    </td>
                    <td data-label="Dokter"><?= $row['nama_dokter']; ?></td>
                    <td data-label="Jadwal"><?= $row['tanggal']; ?> <br> <small>⏰ <?= $row['jam']; ?></small></td>
                    <td data-label="Status"><span class="badge <?= $status_class; ?>"><?= $row['status']; ?></span></td>
                    <td data-label="Aksi">
                        <?php if($row['status'] == 'Pending') { ?>
                            <a href="admin.php?aksi=terima&id=<?= $row['id']; ?>" class="btn-small btn-acc">✔</a>
                            <a href="admin.php?aksi=tolak&id=<?= $row['id']; ?>" class="btn-small btn-reject">✖</a>
                        <?php } else { echo "-"; } ?>
                    </td>
                </tr>
                <?php } 
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; color:#aaa;'>Belum ada booking masuk.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h3>👨‍⚕️ Daftar Dokter Tayang</h3>
            </div>

        <table>
            <thead>
                <tr>
                    <th>Nama Dokter</th>
                    <th>Spesialisasi</th>
                    <th>Rating</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Tampilkan semua dokter
                $docs = mysqli_query($conn, "SELECT * FROM doctors ORDER BY id DESC");
                while($d = mysqli_fetch_assoc($docs)){
                ?>
                <tr>
                    <td data-label="Nama Dokter"><strong><?= $d['nama_dokter']; ?></strong></td>
                    <td data-label="Spesialisasi"><?= $d['spesialisasi']; ?></td>
                    <td data-label="Rating" style="color:#f1c40f;">⭐ <?= $d['rating']; ?></td>
                    <td data-label="Aksi">
                        <a href="admin.php?aksi=hapus_dokter&id=<?= $d['id']; ?>" class="btn-small btn-trash" onclick="return confirm('Yakin mau hapus dokter ini? Data booking terkait juga mungkin akan error.')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <div style="margin-top: 20px; padding-top: 20px; border-top: 1px dashed #ddd;">
            <h4 style="margin-top:0;">+ Tambah Dokter Baru</h4>
            <form action="" method="POST" style="display:flex; gap:10px; flex-wrap:wrap;">
                <input type="text" name="nama" placeholder="Nama Dokter (ex: Dr. Strange)" required style="margin:0; flex:1; min-width:150px;">
                <input type="text" name="spesialisasi" placeholder="Spesialisasi (ex: Psikolog Klinis)" required style="margin:0; flex:1; min-width:150px;">
                <button type="submit" name="tambah_dokter" style="width:auto; min-width:100px; margin:0; background:linear-gradient(135deg, #EC4899 0%, #3B82F6 100%);">Simpan</button>
            </form>
        </div>
    </div>

</div>

</body>
</html>