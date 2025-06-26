<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $judul = $_POST['judul'];
        $deskripsi = $_POST['deskripsi'];
        $durasi = $_POST['durasi'];
        $genre = $_POST['genre'];
        $rating = $_POST['rating'];
        $tahun = $_POST['tahun'];
        $status = $_POST['status'];
        
        $target_dir = "../../assets/images/posters/";
        $poster = "";
        
        if (isset($_FILES["poster"]) && $_FILES["poster"]["error"] == 0) {
            $target_file = $target_dir . basename($_FILES["poster"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
            
            $poster = uniqid() . "." . $imageFileType;
            $target_file = $target_dir . $poster;
            
            if (move_uploaded_file($_FILES["poster"]["tmp_name"], $target_file)) {
                $sql = "INSERT INTO film (judul, deskripsi, durasi, genre, poster, rating, tahun, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssssss", $judul, $deskripsi, $durasi, $genre, $poster, $rating, $tahun, $status);
                
                if ($stmt->execute()) {
                    $_SESSION['success'] = "Film berhasil ditambahkan!";
                    header("Location: manage.php");
                    exit();
                } else {
                    $_SESSION['error'] = "Gagal menambahkan film!";
                }
            }
        }
    }
    
    if ($_POST['action'] == 'edit') {
        $id = $_POST['id'];
        $judul = $_POST['judul'];
        $deskripsi = $_POST['deskripsi'];
        $durasi = $_POST['durasi'];
        $genre = $_POST['genre'];
        $rating = $_POST['rating'];
        $tahun = $_POST['tahun'];
        $status = $_POST['status'];
        
        $sql = "UPDATE film SET judul=?, deskripsi=?, durasi=?, genre=?, rating=?, tahun=?, status=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $judul, $deskripsi, $durasi, $genre, $rating, $tahun, $status, $id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Film berhasil diupdate!";
            header("Location: manage.php");
            exit();
        } else {
            $_SESSION['error'] = "Gagal mengupdate film!";
        }
    }
    
    if ($_POST['action'] == 'delete') {
        $id = $_POST['id'];
        
        $sql = "DELETE FROM film WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Film berhasil dihapus!";
            header("Location: manage.php");
            exit();
        } else {
            $_SESSION['error'] = "Gagal menghapus film!";
        }
    }
}

$sql = "SELECT * FROM film ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Film - Admin Panel</title>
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
        .poster-preview {
            max-width: 150px;
            max-height: 200px;
            object-fit: cover;
        }
        .deskripsi-text {
            max-width: 300px;
            white-space: normal;
            word-wrap: break-word;
        }
        .movie-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .movie-card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .movie-card:hover {
            transform: translateY(-5px);
        }

        .movie-poster {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .movie-poster img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .movie-info {
            padding: 20px;
        }

        .movie-info h2 {
            color: #333;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .movie-info p {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .movie-meta {
            display: flex;
            justify-content: space-between;
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .movie-actions {
            display: flex;
            gap: 10px;
        }

        .btn-edit, .btn-delete {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.3s;
        }

        .btn-edit {
            background: #28a745;
            color: white;
        }

        .btn-edit:hover {
            background: #218838;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background: #c82333;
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
                    <h2 class="mb-4">Kelola Film</h2>
                    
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

                    <!-- Form Tambah Film -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Tambah Film Baru</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="" enctype="multipart/form-data">
                                <input type="hidden" name="action" value="add">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="judul" class="form-label">Judul Film</label>
                                            <input type="text" class="form-control" id="judul" name="judul" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="deskripsi" class="form-label">Deskripsi</label>
                                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="durasi" class="form-label">Durasi (menit)</label>
                                            <input type="number" class="form-control" id="durasi" name="durasi" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="genre" class="form-label">Genre</label>
                                            <input type="text" class="form-control" id="genre" name="genre" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="rating" class="form-label">Rating</label>
                                            <input type="text" class="form-control" id="rating" name="rating" placeholder="Contoh: 8.5/10" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="tahun" class="form-label">Tahun Rilis</label>
                                            <input type="number" class="form-control" id="tahun" name="tahun" min="1900" max="2030" value="2024" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="poster" class="form-label">Poster Film</label>
                                            <input type="file" class="form-control" id="poster" name="poster" accept="image/*" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="status" class="form-label">Status Tayang</label>
                                            <select class="form-select" id="status" name="status" required>
                                                <option value="akan_tayang">Akan Tayang</option>
                                                <option value="sedang_tayang">Sedang Tayang</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Tambah Film</button>
                            </form>
                        </div>
                    </div>

                    <!-- Tabel Film -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Daftar Film</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Poster</th>
                                            <th>Judul</th>
                                            <th>Deskripsi</th>
                                            <th>Durasi</th>
                                            <th>Genre</th>
                                            <th>Rating</th>
                                            <th>Tahun</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <img src="../../assets/images/posters/<?php echo $row['poster']; ?>" 
                                                     class="poster-preview" alt="<?php echo $row['judul']; ?>">
                                            </td>
                                            <td><?php echo $row['judul']; ?></td>
                                            <td class="deskripsi-text"><?php echo substr($row['deskripsi'], 0, 100) . '...'; ?></td>
                                            <td><?php echo $row['durasi']; ?> menit</td>
                                            <td><?php echo $row['genre']; ?></td>
                                            <td><?php echo isset($row['rating']) ? $row['rating'] : 'N/A'; ?></td>
                                            <td><?php echo isset($row['tahun']) ? $row['tahun'] : 'N/A'; ?></td>
                                            <td>
                                                <?php if($row['status'] == 'sedang_tayang'): ?>
                                                    <span class="badge bg-success">Sedang Tayang</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Akan Tayang</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-warning" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editModal<?php echo $row['id']; ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#deleteModal<?php echo $row['id']; ?>">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Film</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST" action="">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="action" value="edit">
                                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                            <div class="mb-3">
                                                                <label class="form-label">Judul Film</label>
                                                                <input type="text" class="form-control" name="judul" value="<?php echo $row['judul']; ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Deskripsi</label>
                                                                <textarea class="form-control" name="deskripsi" rows="3" required><?php echo $row['deskripsi']; ?></textarea>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Durasi (menit)</label>
                                                                <input type="number" class="form-control" name="durasi" value="<?php echo $row['durasi']; ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Genre</label>
                                                                <input type="text" class="form-control" name="genre" value="<?php echo $row['genre']; ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Rating</label>
                                                                <input type="text" class="form-control" name="rating" value="<?php echo isset($row['rating']) ? $row['rating'] : ''; ?>" placeholder="Contoh: 8.5/10" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Tahun Rilis</label>
                                                                <input type="number" class="form-control" name="tahun" value="<?php echo isset($row['tahun']) ? $row['tahun'] : '2024'; ?>" min="1900" max="2030" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Status Tayang</label>
                                                                <select class="form-select" name="status" required>
                                                                    <option value="akan_tayang" <?php echo ($row['status'] == 'akan_tayang') ? 'selected' : ''; ?>>Akan Tayang</option>
                                                                    <option value="sedang_tayang" <?php echo ($row['status'] == 'sedang_tayang') ? 'selected' : ''; ?>>Sedang Tayang</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Modal Delete -->
                                        <div class="modal fade" id="deleteModal<?php echo $row['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Hapus Film</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda yakin ingin menghapus film &quot;<?php echo $row['judul']; ?>"?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <form method="POST" action="">
                                                            <input type="hidden" name="action" value="delete">
                                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 