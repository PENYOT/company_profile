<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    // --- Ambil & amankan input ---
    $id       = escapeString($_GET['id']); // id dikirim lewat URL
    $name     = escapeString($_POST['name']);
    $email    = escapeString($_POST['email']);
    $password = escapeString($_POST['password']);
    $role     = escapeString($_POST['role']);

    // --- Path folder penyimpanan gambar ---
    $storagePath = '../../../storages/user/';

    // --- Ambil data lama untuk cek foto lama ---
    $qSelect = mysqli_query($connect, "SELECT * FROM users WHERE id='$id' LIMIT 1");
    $oldUser = mysqli_fetch_assoc($qSelect);

    if (!$oldUser) {
        echo "
            <script>
                alert('Data user tidak ditemukan!');
                window.location.href = '../../pages/User/index.php';
            </script>
        ";
        exit;
    }

    $imageNew = $oldUser['image']; // default gunakan foto lama

    // --- Jika ada upload gambar baru ---
    if (!empty($_FILES['image']['tmp_name'])) {
        $tmpName = $_FILES['image']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        // Validasi ekstensi file
        $allowedExt = ['jpg', 'jpeg', 'png'];
        if (!in_array($ext, $allowedExt)) {
            echo "<script>alert('Format gambar tidak valid! (Gunakan JPG/PNG)');history.back();</script>";
            exit;
        }

        // Buat nama file unik
        $imageNew = time() . '_' . uniqid() . '.' . $ext;

        // Hapus foto lama jika ada
        if (!empty($oldUser['image']) && file_exists($storagePath . $oldUser['image'])) {
            unlink($storagePath . $oldUser['image']);
        }

        // Simpan file baru
        move_uploaded_file($tmpName, $storagePath . $imageNew);
    }

    // --- Siapkan query update ---
    if (!empty($password)) {
        // Jika password diisi → hash ulang
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $qUpdate = "
            UPDATE users 
            SET 
                name='$name',
                email='$email',
                password='$passwordHash',
                role='$role',
                image='$imageNew',
                updated_at=CURRENT_TIMESTAMP
            WHERE id='$id'
        ";
    } else {
        // Jika password tidak diubah
        $qUpdate = "
            UPDATE users 
            SET 
                name='$name',
                email='$email',
                role='$role',
                image='$imageNew',
                updated_at=CURRENT_TIMESTAMP
            WHERE id='$id'
        ";
    }

    // --- Jalankan query ---
    if (mysqli_query($connect, $qUpdate)) {
        echo "
            <script>
                alert('Data user berhasil diperbarui!');
                window.location.href = '../../pages/User/index.php';
            </script>
        ";
    } else {
        $error = addslashes(mysqli_error($connect));
        echo "
            <script>
                alert('Gagal memperbarui data user: $error');
                window.location.href = '../../pages/User/edit.php?id=$id';
            </script>
        ";
    }
} else {
    echo "
        <script>
            alert('Akses tidak valid!');
            window.location.href = '../../pages/User/index.php';
        </script>
    ";
}
