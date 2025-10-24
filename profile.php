<?php
session_start();
require 'database.php'; // Pastikan database.php terhubung dengan benar

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM users WHERE id = '$userId'");

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    die("Pengguna tidak ditemukan.");
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - GamerShop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #171a21;
            color: #ffffff;
            margin: 0;
            padding: 0;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .profile-card {
            background-color: #1e232b;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
            margin-bottom: 20px;
        }
        
        .profile-card h2 {
            color: #ffffff;
            margin-bottom: 20px;
        }
        
        .profile-data {
            margin-bottom: 20px;
        }
        
        .profile-data label {
            display: block;
            margin-bottom: 5px;
            color: #ffffff;
        }
        
        .profile-data span {
            color: #ffffff;
        }
        
        .purchase-history {
            background-color: #1e232b;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
            padding: 20px;
        }
        
        .purchase-history h2 {
            color: #ffffff;
            margin-bottom: 20px;
        }
        
        .purchase-history ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }
        
        .purchase-history li {
            margin-bottom: 10px;
            border-bottom: 1px solid #2e333b;
            padding-bottom: 10px;
        }
        
        .purchase-history li:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        
        .purchase-history li span {
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="profile-card">
            <h2>Profil Pengguna</h2>
            <div class="profile-data">
                <label for="username">Username:</label>
                <span><?php echo htmlspecialchars($user['username']); ?></span>
            </div>
            <div class="profile-data">
                <label for="email">Email:</label>
                <span><?php echo htmlspecialchars($user['email']); ?></span>
            </div>
            <!-- Tambahkan field lain sesuai kebutuhan -->
            <a href="update_profile.php">Edit Profil</a>
        </div>
        
        <div class="purchase-history">
            <h2>Riwayat Pembelian</h2>
            <ul>
                <?php
                $orders = $conn->query("SELECT * FROM orders WHERE user_id = '$userId'");
                while ($order = $orders->fetch_assoc()) {
                    echo "<li>Pesanan Kamu Saat ini" . " - Total: Rp" . number_format($order['total_price'], 2) . " - Status: " . $order['status'] . "</li>";
                }
                ?>
            </ul>
        </div>
    </div>
</body>
</html>
