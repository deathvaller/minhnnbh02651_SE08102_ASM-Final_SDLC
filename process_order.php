<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'] ?? 1;
    $total_amt = array_sum(array_column($_SESSION['cart'], 'price'));

    try {
        $pdo->beginTransaction();

        $stmt_order = $pdo->prepare("INSERT INTO orders (order_date, status, total_amount, user_id, restaurant_id) VALUES (NOW(), 'pending', ?, ?, 1)");
        $stmt_order->execute([$total_amt, $user_id]);
        $order_id = $pdo->lastInsertId();

        $stmt_detail = $pdo->prepare("INSERT INTO orderdetail (quantity, price, order_id, menu_item_id) VALUES (?, ?, ?, ?)");
        foreach ($_SESSION['cart'] as $item) {
            $stmt_detail->execute([$item['qty'], $item['price'], $order_id, $item['id']]);
        }

        $stmt_pay = $pdo->prepare("INSERT INTO payment (method, payment_status, order_id) VALUES (?, 'unpaid', ?)");
        $stmt_pay->execute([$_POST['payment_method'], $order_id]);

        $pdo->commit();
        unset($_SESSION['cart']);
        echo "<script>alert('Success!'); window.location='index.php';</script>";
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>