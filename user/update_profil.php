<?php
require_once '../config/database.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Cek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $username = trim($_POST['username']);
    
    // Validasi input
    $errors = [];
    
    if (empty($username)) {
        $errors[] = "Username tidak boleh kosong";
    }
    
    // Cek apakah username sudah digunakan (kecuali oleh user yang sedang login)
    if (!empty($username)) {
        $check_query = "SELECT id FROM users WHERE username = ? AND id != ?";
        $check_stmt = $conn->prepare($check_query);
        $check_stmt->bind_param("si", $username, $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $errors[] = "Username sudah digunakan";
        }
    }
    
    // Jika tidak ada error, update data
    if (empty($errors)) {
        try {
            $update_query = "UPDATE users SET username = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_query);
            $update_stmt->bind_param("si", $username, $user_id);
            
            if ($update_stmt->execute()) {
                $_SESSION['success_message'] = "Profil berhasil diperbarui!";
            } else {
                $_SESSION['error_message'] = "Gagal memperbarui profil. Silakan coba lagi.";
            }
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Terjadi kesalahan: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = implode(", ", $errors);
    }
}

// Redirect kembali ke halaman profil
header("Location: profil.php");
exit();
?> 