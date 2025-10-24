<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - GamerShopIndo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #171a21;
            color: #ffffff;
        }
        
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #1e232b;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }
        
        h2 {
            margin-bottom: 20px;
            color: #ffffff;
            text-align: center;
        }
        
        label [for="address"] {
            display: block;
            margin-bottom: 10px;
            color: #ffffff;
        }

        label [for="jenis"] {
            /* display: block; */
            /* margin-bottom: 10px; */
            color: #ffffff;
        }

        label [for="payment"] {
            /* display: block; */
            /* margin-bottom: 10px; */
            color: #ffffff;
        }
        
        textarea {
            width: 100%;
            /* padding: 20px; */
            margin-bottom: 20px;
            border: 1px solid #495057;
            border-radius: 5px;
            background-color: #343a40;
            color: #ffffff;
            resize: none;
        }
        
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            transition: background-color 0.3s ease;
        }
        
        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .email-area {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Checkout</h2>
        <form action="process_checkout.php" method="post">
            <label for="address">Alamat Pengiriman:</label><br>
            <textarea id="address" name="address" required></textarea><br>
            <label for="payment">Metode Pembayaran:</label><br>
            <select name="payment" id="payment">
                <option value="Transfer Bank">Transfer Bank</option>
                <option value="Gopay">GoPay</option>
                <option value="DANA">DANA</option>
            </select><br>
            <br>
            <label for="jenis">Jenis Copy Gamenya:</label><br>
            <select name="jenis" id="jenis">
                <option value="Digital Copy">Digital Copy</option>
                <option value="Hard Copy">Hard Copy</option>
            </select><br>
            <input type="submit" value="Selesaikan Pesanan">
        </form>
    </div>
</body>
</html>
