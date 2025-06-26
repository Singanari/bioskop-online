<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi input
    if (!isset($_POST['jadwal_id']) || !isset($_POST['nama']) || !isset($_POST['jumlah_tiket']) || !isset($_POST['kursi'])) {
        $_SESSION['error'] = "Semua field harus diisi!";
        header("Location: pesan.php");
        exit();
    }

    $jadwal_id = $_POST['jadwal_id'];
    $nama = $_POST['nama'];
    $jumlah_tiket = $_POST['jumlah_tiket'];
    $kursi = $_POST['kursi'];

    // Validasi jumlah kursi yang dipilih
    if (count($kursi) != $jumlah_tiket) {
        $_SESSION['error'] = "Jumlah kursi yang dipilih harus sama dengan jumlah tiket!";
        header("Location: pesan.php");
        exit();
    }

    // Cek ketersediaan kursi
    $kursi_tersedia = true;
    foreach ($kursi as $nomor_kursi) {
        $query = "SELECT status FROM kursi WHERE jadwal_id = ? AND nomor_kursi = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("is", $jadwal_id, $nomor_kursi);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $kursi_data = $result->fetch_assoc();
            if ($kursi_data['status'] == 'terpesan') {
                $kursi_tersedia = false;
                break;
            }
        }
    }

    if (!$kursi_tersedia) {
        $_SESSION['error'] = "Beberapa kursi yang dipilih sudah dipesan!";
        header("Location: pesan.php");
        exit();
    }

    // Ambil harga tiket
    $query = "SELECT harga_tiket FROM jadwal WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $jadwal_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $jadwal = $result->fetch_assoc();
    $total_harga = $jadwal['harga_tiket'] * $jumlah_tiket;

    // Mulai transaksi
    $conn->begin_transaction();

    try {
        // Insert ke tabel pemesanan
        $query = "INSERT INTO pemesanan (jadwal_id, nama, jumlah_tiket, total_harga, status_pembayaran) 
                 VALUES (?, ?, ?, ?, 'belum_bayar')";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("isid", $jadwal_id, $nama, $jumlah_tiket, $total_harga);
        $stmt->execute();
        $pemesanan_id = $conn->insert_id;

        // Update status kursi
        foreach ($kursi as $nomor_kursi) {
            $query = "INSERT INTO kursi (jadwal_id, nomor_kursi, status) 
                     VALUES (?, ?, 'terpesan')";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("is", $jadwal_id, $nomor_kursi);
            $stmt->execute();
        }

        // Commit transaksi
        $conn->commit();

        $_SESSION['success'] = "Pemesanan berhasil! Silakan lakukan pembayaran.";
        header("Location: pesan.php");
        exit();

    } catch (Exception $e) {
        // Rollback jika terjadi error
        $conn->rollback();
        $_SESSION['error'] = "Terjadi kesalahan saat memproses pemesanan!";
        header("Location: pesan.php");
        exit();
    }
} else {
    header("Location: pesan.php");
    exit();
}
?> 