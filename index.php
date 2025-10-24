<?php
session_start();
include 'database.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - GamerShopIndo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style-home.css"> 
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
</head>
<body>
    <nav class="main-nav">
        <div class="wrapper">
            <div class="logo">
                <a href='#'>GamerShopIndo</a></div>
            <div class="main-menu">
                <ul class="left-menu">
                    <li><a href='index.php'>Home</a></li>
                    <li><a href='products.php'>Produk</a></li>
                    <li><a href="about.php">Tentang Kami</a></li>
                    <li><a href="contact.php">Kontak</a></li>
                </ul>
                <ul class="right-menu">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="profile.php"><i class="fas fa-user"></i></a></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i></a></li>
                    <?php else: ?>
                        <li><a href="login.php"><i class="fas fa-user"></i></a></li>
                    <?php endif; ?> 
                </ul>
            </div>
        </div>
    </nav>

    <div class="">
        <!--Section Home-->
        <div class="home-wrapper">
            <section class="wrapper" id="Home">
                <div class="kolom">
                    <p class="deskripsi">Selamat Datang!</p>
                    <h2 class="deksripsi-h2">Di GamerShopIndo<br/>
                        Website Pembelian Game Original<br/> 
                        Semua game terbaru dan original ada disini!</h2>
                    <p class="deksripsi-h3">Yuk langsung cek! <a href="register.php" class="tmbl-putih">Daftar dulu Bosku!</a></p>
                </div>
            </section>
        </div>
    <main class="unggulan">
        <section id="featured-products">
            <h2>Game Unggulan</h2>
            <div class="products">
                <?php
                // Query untuk mendapatkan produk unggulan
                $query = "SELECT * FROM products LIMIT 6";
                $result = $conn->query($query);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<div class='product'>";
                        echo "<img src='assets/images/" . htmlspecialchars($row["image"]) . "' alt='" . htmlspecialchars($row["name"]) . "'>";
                        echo "<h3>" . htmlspecialchars($row["name"]) . "</h3>";
                        echo "<p>" . htmlspecialchars($row["description"]) . "</p>";
                        echo "<p class='price'>Rp" . htmlspecialchars($row["price"]) . "</p>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>Tidak ada produk unggulan saat ini.</p>";
                }
                ?>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> GamerShopIndo. Semua hak dilindungi.</p>
    </footer>
</body>
</html>
