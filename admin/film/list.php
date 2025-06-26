<?php
session_start();
require_once '../../config/database.php';

$sql = "SELECT * FROM film ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Film - Admin Panel</title>
    <!-- Bootstrap CSS -->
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
                    <a href="list.php"><i class="fas fa-film me-2"></i> List Film</a>
                    <a href="manage.php"><i class="fas fa-edit me-2"></i> Manage Film</a>
                    <a href="../jadwal/list.php"><i class="fas fa-calendar me-2"></i> List Jadwal</a>
                    <a href="../jadwal/manage.php"><i class="fas fa-calendar-alt me-2"></i> Manage Jadwal</a>
                    <a href="../jadwal/pesan.php"><i class="fas fa-ticket-alt me-2"></i> Pesan Tiket</a>
                    <a href="../kursi.php"><i class="fas fa-chair me-2"></i> Kelola Kursi</a>
                    <a href="../../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="container-fluid">
                    <h2 class="mb-4">Daftar Film</h2>
                    
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Poster</th>
                                            <th>Judul Film</th>
                                            <th>Deskripsi</th>
                                            <th>Genre</th>
                                            <th>Durasi</th>
                                            <th>Status</th>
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
                                                     class="poster-preview" alt="<?php echo $row['judul']; ?>"
                                                     style="max-width: 100px; height: auto;">
                                            </td>
                                            <td><?php echo $row['judul']; ?></td>
                                            <td class="deskripsi-text"><?php echo substr($row['deskripsi'], 0, 100) . '...'; ?></td>
                                            <td><?php echo $row['genre']; ?></td>
                                            <td><?php echo $row['durasi']; ?> menit</td>
                                            <td>
                                                <?php if($row['status'] == 'sedang_tayang'): ?>
                                                    <span class="badge bg-success">Sedang Tayang</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Akan Tayang</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">
                                <a href="manage.php" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Tambah Film Baru
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 