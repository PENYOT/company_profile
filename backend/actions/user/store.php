<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    // Ambil data dari form
    $name = escapeString($_POST['name']);
    $email = escapeString($_POST['email']);
    $password = escapeString($_POST['password']);
    $role = isset($_POST['role']) ? escapeString($_POST['role']) : 'staff';

    // Validasi input wajib
    if (empty($name) || empty($email) || empty($password)) {
        echo "
            <script>
                alert('Nama, email, dan password wajib diisi!');
                window.history.back();
            </script>
        ";
        exit;
    }

    // Direktori penyimpanan gambar
    $storages = "../../../storages/user/";
    $imageNew = null;

    // Cek upload gambar
    if (!empty($_FILES['image']['tmp_name'])) {
        $fileTmp  = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileSize = $_FILES['image']['size'];
        $fileType = mime_content_type($fileTmp);

        // Validasi tipe file
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!in_array($fileType, $allowedTypes)) {
            echo "
                <script>
                    alert('Hanya boleh upload file gambar (JPG, PNG, GIF)!');
                    window.history.back();
                </script>
            ";
            exit;
        }

        // Validasi ukuran (maks 3MB)
        if ($fileSize > 3 * 1024 * 1024) {
            echo "
                <script>
                    alert('Ukuran gambar maksimal 3MB!');
                    window.history.back();
                </script>
            ";
            exit;
        }

        // Rename file unik
        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        $imageNew = time() . '_' . uniqid() . '.' . $ext;

        // Upload file ke folder
        move_uploaded_file($fileTmp, $storages . $imageNew);
    }

    // Hash password agar aman
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Query insert data user
    $query = "
        INSERT INTO users (name, email, password, role, image)
        VALUES ('$name', '$email', '$passwordHash', '$role', '$imageNew')
    ";

    if (mysqli_query($connect, $query)) {
        echo "
            <script>
                alert('✅ User berhasil ditambahkan!');
                window.location.href = '../../pages/User/index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('❌ Gagal menambahkan user: " . mysqli_error($connect) . "');
                window.history.back();
            </script>
        ";
    }
}
?>
