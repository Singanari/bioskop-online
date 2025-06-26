<?php
session_start();
require_once 'config/database.php';

if(isset($_SESSION['user_id'])) {
    if($_SESSION['role'] == 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: user/index.php");
    }
    exit();
}

if(isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Cek username sudah ada atau belum
    $check_query = "SELECT * FROM users WHERE username = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if($result->num_rows > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $query = "INSERT INTO users (username, password) VALUES (?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $username, $password);
        
        if($stmt->execute()) {
            $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
            header("Location: login.php");
            exit();
        } else {
            $error = "Terjadi kesalahan! Silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: url('https://images.unsplash.com/photo-1464983953574-0892a716854b?auto=format&fit=crop&w=1500&q=80') no-repeat;
            background-size: cover;
            background-position: center;
        }
        .wrapper {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 400px;
            height: 500px;
            box-shadow: 0 0 60px #000;
            border-radius: 10px;
            background: rgba(0,0,0,0.7);
        }
        h2 {
            font-size: 2em;
            color: #fff;
            text-align: center;
        }
        .input-group {
            position: relative;
            width: 320px;
            margin: 30px 0;
        }
        .input-group input {
            width: 100%;
            height: 40px;
            font-size: 1em;
            color: #fff;
            padding: 0 10px 0 35px;
            background: transparent;
            border: 1px solid #fff;
            outline: none;
            border-radius: 5px;
        }
        .input-group input::placeholder {
            color: rgba(255, 255, 255, .3);
        }
        .input-group .icon {
            position: absolute;
            display: block;
            left: 10px;
            color: #fff;
            font-size: 1.2em;
            line-height: 45px;
        }
        .btn {
            position: relative;
            width: 100%;
            height: 40px;
            background: #00c2a7;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .4);
            font-size: 1em;
            color: #fff;
            font-weight: 500;
            cursor: pointer;
            border-radius: 5px;
            border: none;
            outline: none;
            transition: .5s;
        }
        .btn:hover {
            background: #fff;
            color: #00c2a7;
        }
        .sign-link {
            font-size: .9em;
            text-align: center;
            margin: 25px 0;
        }
        .sign-link p {
            color: #fff;
        }
        .sign-link p a {
            color: #00c2a7;
            text-decoration: none;
            font-weight: 600;
        }
        .sign-link p a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body class="bg-light">
    <div class="wrapper">
        <form method="POST" action="">
            <h2>Register User</h2>
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <div class="input-group">
                <span class="icon"><i class="bi bi-person"></i></span>
                <input type="text" id="username" name="username" placeholder="Username" required>
            </div>
            <div class="input-group">
                <span class="icon"><i class="bi bi-lock"></i></span>
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" name="register" class="btn">Register</button>
            <div class="sign-link">
                <p>Sudah punya akun? <a href="login.php">Login disini</a></p>
            </div>
        </form>
    </div>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 