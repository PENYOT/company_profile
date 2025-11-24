<?php
session_start();
include '../../app.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil input
    $email = mysqli_real_escape_string($connect, $_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Cek data user berdasarkan email
    $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($connect, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['name'];
            $_SESSION['email']    = $user['email'];
            $_SESSION['role']     = $user['role'];

            echo "
                <script>
                    alert('Login berhasil. Selamat datang, {$user['name']}!');
                    window.location.href = '../dashboard/index.php';
                </script>
            ";
            exit;
        } else {
            echo "
                <script>
                    alert('Password salah!');
                    window.location.href = 'login1.php';
                </script>
            ";
            exit;
        }
    } else {
        echo "
            <script>
                alert('Email tidak terdaftar!');
                window.location.href = 'login1.php';
            </script>
        ";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Admin Panel</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #007bff, #6610f2);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }

        .login-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            padding: 40px 35px;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .login-card h3 {
            margin-bottom: 25px;
            font-weight: 600;
            color: #333;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-login {
            border-radius: 10px;
            background: #007bff;
            color: white;
            font-weight: 500;
        }

        .btn-login:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <img src="../../../storages/abouts/1758178565_logo.png" alt="Logo" class="mb-3" width="70">
        <h3>Login Admin/Staff</h3>
        <form method="POST" action="">
            <div class="mb-3 text-start">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" class="form-control" id="email" name="email" required placeholder="Masukkan email Anda">
            </div>
            <div class="mb-3 text-start">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password">
            </div>
            <button type="submit" class="btn btn-login w-100 py-2 mt-2">Login</button>
        </form>
        <p class="mt-4 text-muted small">© <?= date('Y') ?> Company Profile</p>
    </div>

</body>

</html>