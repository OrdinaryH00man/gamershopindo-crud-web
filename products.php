<?php
session_start(); // Start session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
}
include 'database.php';

if(isset($_POST['add_to_cart']) && isset($_POST['product_id'])) {
    $productId = $_POST['product_id'];

    if(isset($_SESSION['shopping_cart'][$productId])) {
        $_SESSION['shopping_cart'][$productId]++;
    } else {
        $_SESSION['shopping_cart'][$productId] = 1;
    }
}

// Query 
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - GamerShopIndo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #171a21;
            color: #fff;
        }
        .container {
            width: 80%;
            margin: auto;
            overflow: hidden;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #1b2838;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #1b2838;
            color: #fff;
        }
        tr:nth-child(even) {background-color: #1b2838;}
        a {
            text-decoration: none;
            color: #66c0f4;
            cursor: pointer;
        }
        a:hover {
            color: #fff;
        }
        .header {
            background-color: #1b2838;
            color: #fff;
            padding: 10px 0;
            text-align: center;
        }
        .add-btn {
            display: inline-block;
            margin: 20px 0;
            padding: 10px 20px;
            background-color: #66c0f4;
            color: #171a21;
            text-decoration: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .add-btn:hover {
            background-color: #2f6e93;
        }
        .success-message {
            background-color: #357a38;
            border: 1px solid #1b2838;
            color: #fff;
            margin-top: 10px;
            padding: 15px;
            border-radius: 5px;
        }
        .add-to-cart-btn {
            background-color: #66c0f4;
            /* color: #fff; */
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .add-to-cart-btn:hover {
            background-color: #2f6e93;
            color: #fff;
        }
        .edit-btn, .delete-btn {
            background-color: #66c0f4;
            color: #171a21;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            margin-right: 5px;
            font-size: 13px;
        }
        .edit-btn:hover, .delete-btn:hover {
            background-color: #2f6e93;
        }
        .product-image {
            width: 50px;
            height: auto;
        }
    </style>

</head>
<body>
    <div class="header">
        <h1>Game Yang Tersedia</h1>
    </div>
    <div class="container">
        <?php if (isAdmin()): ?>
        <a href="add_product.php" class="add-btn">Tambah Item</a>
        <?php endif; ?>  
        <table>
            <thead>
                <tr>
                    <th></th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Tambah ke Keranjang</th>
                    <?php if(isAdmin()): ?>
                    <th>Action</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo "<img class='product-image' src='assets/images/" . htmlspecialchars($row["image"]) . "' alt='" . htmlspecialchars($row["name"]) . "'>"; ?></td>
                            <td><?= htmlspecialchars($row["name"]); ?></td>
                            <td>Rp<?= number_format($row["price"], 2, ',', '.'); ?></td>
                            <td>
                                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                                    <input type="hidden" name="product_id" value="<?= $row["id"]; ?>">
                                    <input type="submit" name="add_to_cart" class="add-to-cart-btn" value="Tambah ke Keranjang">
                                </form>
                            </td>
                            <?php if(isAdmin()): ?>
                            <td>
                                <a href='edit_product.php?id=<?= $row["id"]; ?>' class="edit-btn">Edit</a>
                                <a href='delete_product.php?id=<?= $row["id"]; ?>' class="delete-btn" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Hapus</a>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan='5'>Belum ada produk yang ditambahkan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <a href="cart.php" class="add-btn">Keranjang</a>
        <a href="index.php" class="add-btn">Kembali</a>
    </div>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
        $product_id = $_POST['product_id'];
        echo "<div class='success-message'>Produk telah ditambahkan ke keranjang.</div>";
    }
    ?>
</body>
</html>