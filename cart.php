<?php
session_start();
require 'database.php';

// Kurangi Item
if(isset($_POST['decrease_qty']) && isset($_POST['product_id'])) {
    $productId = $_POST['product_id'];
    if(isset($_SESSION['shopping_cart'][$productId])) {
        $_SESSION['shopping_cart'][$productId]--;
        if($_SESSION['shopping_cart'][$productId] <= 0) {
            unset($_SESSION['shopping_cart'][$productId]); // Menghilangkan item jika 0
        }
    }
}

// Tambah Item
if(isset($_POST['increase_qty']) && isset($_POST['product_id'])) {
    $productId = $_POST['product_id'];
    if(isset($_SESSION['shopping_cart'][$productId])) {
        $_SESSION['shopping_cart'][$productId]++;
    }
}

if(isset($_POST['remove_product']) && isset($_POST['product_id'])) {
    $productId = $_POST['product_id'];
    if(isset($_SESSION['shopping_cart'][$productId])) {
        unset($_SESSION['shopping_cart'][$productId]); // Hilangkan Item
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #171a21;
            color: #fff;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #1b2838;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #1b2838;
        }
        a {
            text-decoration: none;
            background-color: #0275d8;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            margin-right: 10px;
        }
        a:hover {
            background-color: #01447e;
        }
        .action-btns {
            display: flex;
            align-items: center;
        }
        .action-btns button {
            background-color: #0275d8;
            color: #fff;
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            margin-right: 5px;
            cursor: pointer;
        }
        .action-btns button:hover {
            background-color: #01447e;
        }
        .qty-input {
            width: 30px;
            text-align: center;
        }
    </style>
</head>

<body>
    <h2>Keranjang Belanja</h2>
    
    <?php
$totalPrice = 0;

if(isset($_SESSION['shopping_cart']) && count($_SESSION['shopping_cart']) > 0) {
    echo "<table>";
    echo "<tr><th>Nama Produk</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr>";
    foreach($_SESSION['shopping_cart'] as $productId => $qty) {
        // Info Produk dari Database
        $productQuery = $conn->query("SELECT name, price FROM products WHERE id = $productId");
        if($product = $productQuery->fetch_assoc()) {
            $subtotal = $product['price'] * $qty;
            echo "<tr>";
            echo "<td>" . htmlspecialchars($product['name']) . "</td>";
            echo "<td>
                    <form action='' method='post'>
                        <input type='hidden' name='product_id' value='$productId'>
                        <button type='submit' name='decrease_qty'>-</button>
                        <input type='text' class='qty-input' name='quantity' value='$qty' readonly>
                        <button type='submit' name='increase_qty'>+</button>
                    </form>
                  </td>";
            echo "<td>Rp" . number_format($product['price'], 2) . "</td>";
            echo "<td>Rp" . number_format($subtotal, 2) . "</td>";
            echo "</tr>";
            $totalPrice += $subtotal;
        }
    }
    echo "</table>";
    echo "<p>Total Harga: Rp" . number_format($totalPrice, 2) . "</p>";
    echo '<a href="checkout.php">Checkout</a>';
    echo '<a href="products.php">Kembali</a>';
} else {
    echo "Keranjang Anda kosong.<br>";
    echo "<br>";
    echo "<br>";
    echo "<br>";
    
    echo '<a href="products.php">Kembali</a>';
}
?>

</body>
</html>
