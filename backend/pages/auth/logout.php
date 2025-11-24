<?php
session_start();
include '../../../config/connection.php'; // sesuaikan path-nya

if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    $logoutTime = date('Y-m-d H:i:s');

    // Update aktivitas login terakhir
    $qUpdate = "UPDATE user_activities 
                SET logout_at = '$logoutTime' 
                WHERE user_id = '$userId' 
                AND activity = 'Login' 
                AND logout_at IS NULL
                ORDER BY id DESC LIMIT 1";
    mysqli_query($connect, $qUpdate);

    // Tambahkan log logout
    $qInsert = "
        INSERT INTO user_activities (user_id, activity, description, ip_address, user_agent, created_at, logout_at)
        VALUES (
            '$userId',
            'Logout',
            'User telah keluar dari sistem',
            '$ipAddress',
            '$userAgent',
            '$logoutTime',
            '$logoutTime'
        )";
    mysqli_query($connect, $qInsert);
}

// Bersihkan session
session_unset();
session_destroy();

// Hapus cookie session di browser
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Redirect ke halaman login
header("Location: login1.php");
exit;
