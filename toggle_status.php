<?php
require 'db.php';
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT status FROM menuitem WHERE menu_item_id = ?");
$stmt->execute([$id]);
$current = $stmt->fetch();

$new_status = ($current['status'] == 'available') ? 'unavailable' : 'available';

$update = $pdo->prepare("UPDATE menuitem SET status = ? WHERE menu_item_id = ?");
$update->execute([$new_status, $id]);

header("Location: merchant_dashboard.php");
?>