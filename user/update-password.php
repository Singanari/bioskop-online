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
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    
    // Validasi input
    $errors = [];
    
    if (empty($password_lama)) {
        $errors[] = "Password lama tidak boleh kosong";
    }
    
    if (empty($password_baru)) {
        $errors[] = "Password baru tidak boleh kosong";
    } elseif (strlen($password_baru) < 6) {
        $errors[] = "Password baru minimal 6 karakter";
    }
    
    if (empty($konfirmasi_password)) {
        $errors[] = "Konfirmasi password tidak boleh kosong";
    } elseif ($password_baru !== $konfirmasi_password) {
        $errors[] = "Konfirmasi password tidak cocok";
    }
    
    // Jika tidak ada error, cek password lama dan update
    if (empty($errors)) {
        try {
            // Ambil password lama dari database
            $check_query = "SELECT password FROM users WHERE id = ?";
            $check_stmt = $conn->prepare($check_query);
            $check_stmt->bind_param("i", $user_id);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            
            if ($check_result->num_rows > 0) {
                $user_data = $check_result->fetch_assoc();
                
                // Verifikasi password lama
                if (password_verify($password_lama, $user_data['password'])) {
                    // Hash password baru
                    $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
                    
                    // Update password
                    $update_query = "UPDATE users SET password = ? WHERE id = ?";
                    $update_stmt = $conn->prepare($update_query);
                    $update_stmt->bind_param("si", $hashed_password, $user_id);
                    
                    if ($update_stmt->execute()) {
                        $_SESSION['success_message'] = "Password berhasil diubah!";
                    } else {
                        $_SESSION['error_message'] = "Gagal mengubah password. Silakan coba lagi.";
                    }
                } else {
                    $_SESSION['error_message'] = "Password lama tidak benar";
                }
            } else {
                $_SESSION['error_message'] = "User tidak ditemukan";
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