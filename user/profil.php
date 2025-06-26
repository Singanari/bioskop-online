<?php
require_once '../config/database.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Ambil data user
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,700,800" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Montserrat', helvetica, arial, sans-serif;
            font-size: 14px;
            color: #000000;
            line-height: 1.5;
            font-weight: 400;
            overflow-x: hidden;
            min-height: 100vh;
        }

        * {
            transition: .4s;
        }

        .sidebar {
            min-height: 100vh;
            background-color: rgba(52, 58, 64, 0.9);
            backdrop-filter: blur(10px);
        }
        
        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            transition: all 0.3s ease;
        }
        
        .sidebar a:hover {
            background-color: rgba(73, 80, 87, 0.8);
            transform: translateX(5px);
        }
        
        .sidebar a.active {
            background-color: #2a9fff;
            border-left: 4px solid #fff;
        }

        .content { 
            padding: 20px; 
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
            color: #000000;
        }

        .page-header h1 {
            color: #000000;
            font-size: 3em;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(255,255,255,0.3);
        }

        .page-header p {
            font-size: 1.1em;
            opacity: 0.8;
            font-weight: 300;
            color: #000000;
        }

        .profile-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            color: #000000;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 15px 35px rgba(0,0,0,0.3);
        }

        .profile-card .card-body {
            padding: 2rem;
        }

        .profile-card .card-title {
            color: #000000;
            font-weight: 700;
            font-size: 1.5em;
            margin-bottom: 1.5rem;
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255,255,255,0.3);
            box-shadow: 0px 8px 25px rgba(0,0,0,0.3);
            transition: all 0.4s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.05);
            border-color: #2a9fff;
        }

        .profile-name {
            color: #000000;
            font-weight: 700;
            font-size: 1.5em;
            margin: 1rem 0 0.5rem 0;
        }

        .profile-email {
            color: #000000;
            font-size: 1em;
            opacity: 0.8;
        }

        .form-label {
            color: #000000;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-control {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px;
            color: #000000;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(255,255,255,0.15);
            border-color: #2a9fff;
            box-shadow: 0px 0px 15px rgba(42,159,255,0.3);
            color: #000000;
        }

        .form-control::placeholder {
            color: rgba(0,0,0,0.6);
        }

        .btn {
            padding: .8rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(45deg, #007bff, #2a9fff);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #0056b3, #1a7bb8);
            transform: translateY(-2px);
            box-shadow: 0px 5px 15px rgba(0, 123, 255, 0.3);
            color: white;
        }

        .btn-warning {
            background: linear-gradient(45deg, #ffc107, #ff8c00);
            color: white;
        }

        .btn-warning:hover {
            background: linear-gradient(45deg, #e0a800, #e67e00);
            transform: translateY(-2px);
            box-shadow: 0px 5px 15px rgba(255, 193, 7, 0.3);
            color: white;
        }

        .alert {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px;
            color: #000000;
            backdrop-filter: blur(10px);
            margin-bottom: 2rem;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            border-color: rgba(40, 167, 69, 0.3);
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            border-color: rgba(220, 53, 69, 0.3);
        }

        .alert i {
            color: inherit;
        }

        .btn-close {
            filter: invert(1);
        }

        @media screen and (max-width: 768px) {
            .page-header h1 {
                font-size: 2.2em;
            }
            
            .profile-card .card-body {
                padding: 1.5rem;
            }
            
            .profile-avatar {
                width: 120px;
                height: 120px;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="p-3 text-white">
                    <h4><i class="fas fa-film me-2"></i>Bioskop</h4>
                </div>
                <nav>
                    <a href="index.php"><i class="fas fa-home me-2"></i> Beranda</a>
                    <a href="film.php"><i class="fas fa-film me-2"></i> Film</a>
                    <a href="jadwal.php"><i class="fas fa-calendar me-2"></i> Jadwal</a>
                    <a href="tiket-saya.php"><i class="fas fa-ticket-alt me-2"></i> Tiket Saya</a>
                    <a href="riwayat.php"><i class="fas fa-history me-2"></i> Riwayat Transaksi</a>
                    <a href="profil.php" class="active"><i class="fas fa-user me-2"></i> Profil</a>
                    <a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="page-header">
                    <h1>Profil Saya</h1>
                    <p>Kelola informasi profil dan keamanan akun Anda</p>
                </div>
                
                <!-- Pesan Sukses/Error -->
                <?php if (isset($_SESSION['success_message'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success_message']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['success_message']); ?>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error_message']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['error_message']); ?>
                <?php endif; ?>
                
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="profile-card text-center">
                                <div class="card-body">
                                    <img src="https://via.placeholder.com/150/2a9fff/ffffff?text=<?php echo substr($user['username'], 0, 1); ?>" class="profile-avatar mb-3" alt="Profile Avatar">
                                    <h4 class="profile-name"><?php echo htmlspecialchars($user['username']); ?></h4>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <div class="profile-card mb-4">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fas fa-user-edit me-2"></i>Edit Profil</h5>
                                    <form action="update_profil.php" method="POST">
                                        <div class="mb-3">
                                            <label for="username" class="form-label">Username</label>
                                            <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="profile-card">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fas fa-lock me-2"></i>Ganti Password</h5>
                                    <form action="update-password.php" method="POST">
                                        <div class="mb-3">
                                            <label for="password_lama" class="form-label">Password Lama</label>
                                            <input type="password" class="form-control" id="password_lama" name="password_lama" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="password_baru" class="form-label">Password Baru</label>
                                            <input type="password" class="form-control" id="password_baru" name="password_baru" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="konfirmasi_password" class="form-label">Konfirmasi Password Baru</label>
                                            <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" required>
                                        </div>
                                        <button type="submit" class="btn btn-warning">
                                            <i class="fas fa-key me-2"></i>Ganti Password
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 