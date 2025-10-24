<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - GamerShopIndo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('assets/css/bg-about.jpeg');
            background-size: cover;
            background-position: center;
        }
        
        .overlay {
            background-color: rgba(0, 0, 0, 0.5);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        main {
            padding: 20px;
        }
        
        .about-us {
            background-color: #1e232b;
            padding: 100px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }
        
        h1 {
            margin-bottom: 20px;
            color: #ffffff;
            text-align: center;
        }
        
        p {
            margin-bottom: 15px;
            line-height: 1.6;
            color: #ffffff;
        }
        
        a {
            color: #4CAF50;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        a:hover {
            color: #45a049;
        }

        .home-btn {
            color: #45a049;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }
        
        .home-btn:hover {
            color: #ffffff;
        }

    </style>
</head>
<body>
    <div class="overlay">
        <main>
            <section class="about-us">
                <h1>Tentang Kami</h1>
                <p>GamerShopIndo adalah toko pembelian game original yang berkomitmen untuk menyediakan game-game terbaru dengan harga bersaing. Didirikan pada tahun 2020, kami telah melayani ribuan pelanggan dan terus berupaya untuk meningkatkan layanan kami.</p>
                <p>Misi kami adalah untuk memudahkan setiap orang menemukan game yang mereka inginkan dengan proses mudah dan cepat.</p>
                <p>Untuk informasi lebih lanjut tentang produk kami atau jika Anda memiliki pertanyaan, jangan ragu untuk <a href="contact.php">menghubungi kami</a>.</p>
            <a href="index.php" class="home-btn">Kembali ke Home</a>
            </section>
        </main>
    </div>
</body>
</html>
