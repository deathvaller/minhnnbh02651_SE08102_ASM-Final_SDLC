<?php
session_start();
require 'db.php';

// Kiểm tra nếu giỏ hàng trống (Mẹo: Giả lập giỏ hàng bằng Session)
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>alert('Your cart is empty!'); window.location='index.php';</script>";
    exit();
}

$total_bill = 0;
foreach($_SESSION['cart'] as $item) {
    $total_bill += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Foodies</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h1>FOODIES | Checkout</h1></header>

    <div class="checkout-container">
        <div class="checkout-form">
            <h2>Delivery Details</h2>
            <form action="process_order.php" method="POST">
                <label>Delivery Address</label>
                <textarea name="address" required placeholder="Enter your full address..."></textarea>
                
                <label>Payment Method</label>
                <select name="payment_method">
                    <option value="Cash">Cash on Delivery (COD)</option>
                    <option value="E-wallet">E-wallet (Momo/ZaloPay)</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                </select>

                <label>Delivery Notes</label>
                <input type="text" name="notes" placeholder="e.g. Please call before arrival">
                
                <button type="submit" class="btn-place-order">PLACE ORDER NOW</button>
            </form>
        </div>

        <div class="order-summary">
            <h2>Order Summary</h2>
            <?php foreach($_SESSION['cart'] as $dish): ?>
            <div class="summary-item">
                <span><?php echo $dish['name']; ?> (x<?php echo $dish['quantity']; ?>)</span>
                <span><?php echo number_format($dish['price'] * $dish['quantity']); ?> VND</span>
            </div>
            <?php endforeach; ?>
            <hr>
            <div class="total-row">
                <strong>Grand Total:</strong>
                <strong><?php echo number_format($total_bill); ?> VND</strong>
            </div>
        </div>
    </div>
</body>
</html>