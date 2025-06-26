<?php
session_start();
require_once '../../config/database.php';

// Cek apakah user sudah login dan memiliki role admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../../login.php");
    exit();
}

// Proses Tambah Jadwal
if(isset($_POST['film']) && isset($_POST['tanggal']) && isset($_POST['jam_mulai']) && isset($_POST['harga'])) {
    $film_id = $_POST['film'];
    $tanggal = $_POST['tanggal'];
    $waktu_mulai = $_POST['jam_mulai'];
    $harga_tiket = $_POST['harga'];
    
    $query = "INSERT INTO jadwal (film_id, tanggal, waktu_mulai, harga_tiket) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issd", $film_id, $tanggal, $waktu_mulai, $harga_tiket);
    
    if($stmt->execute()) {
        $_SESSION['success'] = "Jadwal berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Gagal menambahkan jadwal!";
    }
    header("Location: list.php");
    exit();
}

// Proses Edit Jadwal
if(isset($_POST['id']) && isset($_POST['film']) && isset($_POST['tanggal']) && isset($_POST['jam_mulai']) && isset($_POST['harga'])) {
    $id = $_POST['id'];
    $film_id = $_POST['film'];
    $tanggal = $_POST['tanggal'];
    $waktu_mulai = $_POST['jam_mulai'];
    $harga_tiket = $_POST['harga'];
    
    $query = "UPDATE jadwal SET film_id = ?, tanggal = ?, waktu_mulai = ?, harga_tiket = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issdi", $film_id, $tanggal, $waktu_mulai, $harga_tiket, $id);
    
    if($stmt->execute()) {
        $_SESSION['success'] = "Jadwal berhasil diperbarui!";
    } else {
        $_SESSION['error'] = "Gagal memperbarui jadwal!";
    }
    header("Location: list.php");
    exit();
}

// Proses Hapus Jadwal
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    // Cek apakah jadwal masih memiliki pemesanan
    $check_query = "SELECT * FROM pemesanan WHERE jadwal_id = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("i", $id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if($result->num_rows > 0) {
        $_SESSION['error'] = "Jadwal tidak dapat dihapus karena masih memiliki pemesanan!";
    } else {
        $query = "DELETE FROM jadwal WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id);
        
        if($stmt->execute()) {
            $_SESSION['success'] = "Jadwal berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus jadwal!";
        }
    }
    header("Location: list.php");
    exit();
}

// Jika tidak ada aksi yang sesuai
header("Location: list.php");
exit();
?> 