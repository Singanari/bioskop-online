<?php
session_start();
require_once '../config/database.php';

// Cek apakah user sudah login dan memiliki role admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if(isset($_POST['kursi_id']) && isset($_POST['status'])) {
    $kursi_id = $_POST['kursi_id'];
    $status = $_POST['status'];
    
    $query = "UPDATE kursi SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $status, $kursi_id);
    
    if($stmt->execute()) {
        $_SESSION['success'] = "Status kursi berhasil diperbarui!";
    } else {
        $_SESSION['error'] = "Gagal memperbarui status kursi!";
    }
} else {
    $_SESSION['error'] = "Data tidak valid!";
}

// Redirect kembali ke halaman kursi dengan jadwal yang sama
header("Location: kursi.php" . (isset($_POST['jadwal_id']) ? "?jadwal_id=" . $_POST['jadwal_id'] : ""));
exit();
?> 