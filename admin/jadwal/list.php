<?php
session_start();
require_once '../../config/database.php';




$query = "SELECT j.*, f.judul, f.poster 
          FROM jadwal j 
          JOIN film f ON j.film_id = f.id 
          ORDER BY j.tanggal DESC, j.waktu_mulai ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Jadwal - Admin Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content {
            padding: 20px;
        }
        .poster-thumbnail {
            width: 100px;
            height: 150px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="p-3 text-white">
                    <h4>Admin Panel</h4>
                </div>
                <nav>
                    <a href="../index.php"><i class="fas fa-home me-2"></i> Dashboard</a>
                    <a href="../manage_user.php"><i class="fas fa-users me-2"></i> Kelola User</a>
                    <a href="../laporan.php"><i class="fas fa-file-pdf me-2"></i> Laporan Tiket</a>
                    <a href="../film/list.php"><i class="fas fa-film me-2"></i> List Film</a>
                    <a href="../film/manage.php"><i class="fas fa-edit me-2"></i> Manage Film</a>
                    <a href="list.php"><i class="fas fa-calendar me-2"></i> List Jadwal</a>
                    <a href="manage.php"><i class="fas fa-calendar-alt me-2"></i> Manage Jadwal</a>
                    <a href="pesan.php"><i class="fas fa-ticket-alt me-2"></i> Pesan Tiket</a>
                    <a href="../kursi.php"><i class="fas fa-chair me-2"></i> Kelola Kursi</a>
                    <a href="../../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Daftar Jadwal Film</h2>
                        <a href="manage.php" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-2"></i> Tambah Jadwal
                        </a>
                    </div>

                    <?php if(isset($_SESSION['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php 
                            echo $_SESSION['success'];
                            unset($_SESSION['success']);
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if(isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php 
                            echo $_SESSION['error'];
                            unset($_SESSION['error']);
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>No</th>
                                            <th>Poster</th>
                                            <th>Judul Film</th>
                                            <th>Tanggal</th>
                                            <th>Waktu Mulai</th>
                                            <th>Harga Tiket</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $no = 1;
                                        while($row = $result->fetch_assoc()): 
                                        ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td>
                                                <img src="../../assets/images/posters/<?php echo $row['poster']; ?>" 
                                                     alt="<?php echo $row['judul']; ?>" 
                                                     class="poster-thumbnail">
                                            </td>
                                            <td><?php echo $row['judul']; ?></td>
                                            <td><?php echo date('d F Y', strtotime($row['tanggal'])); ?></td>
                                            <td><?php echo $row['waktu_mulai']; ?></td>
                                            <td>Rp <?php echo number_format($row['harga_tiket'], 0, ',', '.'); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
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