<?php
session_start();

// Add item to the cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productName = $_POST['product_name'];
    $productPrice = $_POST['product_price'];
    $productImage = $_POST['product_image']; // Store image URL

    // Add product to session cart
    $_SESSION['cart'][] = [
        'name' => $productName,
        'price' => $productPrice,
        'image' => $productImage // Add image to the cart
    ];
}

// Remove an item from the cart
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['index'])) {
    $index = $_GET['index'];
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
    }
}

// Clear the cart
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    unset($_SESSION['cart']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            margin: 0;
        }
        h1 {
            color: crimson;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        .cart-total {
            text-align: right;
            font-weight: bold;
        }
        button, a {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px 0;
            background-color: crimson;
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            text-align: center;
        }
        button:hover, a:hover {
            background-color: darkred;
        }
        .empty-cart {
            text-align: center;
            font-size: 18px;
        }
        .cart-item img {
            width: 80px;
            height: auto;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <h1>Your Cart</h1>

    <?php if (!empty($_SESSION['cart'])): ?>
        <table>
            <tr>
                <th>Image</th>
                <th>Product Name</th>
                <th>Price (RS)</th>
                <th>Action</th>
            </tr>
            <?php $total = 0; ?>
            <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                <tr>
                    <td class="cart-item"><img src="<?= htmlspecialchars($item['image']) ?>" alt="Product Image"></td>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td>RS <?= htmlspecialchars($item['price']) ?></td>
                    <td>
                        <a href="cart.php?action=remove&index=<?= $index ?>" style="background-color: darkorange;">Remove</a>
                    </td>
                </tr>
                <?php $total += $item['price']; ?>
            <?php endforeach; ?>
            <tr>
                <td class="cart-total">Total:</td>
                <td class="cart-total">RS <?= $total ?></td>
                <td></td>
            </tr>
        </table>
        <div style="text-align: center;">
            <a href="cart.php?action=clear" style="background-color: black;">Clear Cart</a>
            <a href="products.php">Continue Shopping</a>
        </div>
    <?php else: ?>
        <p class="empty-cart">Your cart is empty!</p>
        <a href="products.php">Go Shopping</a>
    <?php endif; ?>
</body>
</html>
