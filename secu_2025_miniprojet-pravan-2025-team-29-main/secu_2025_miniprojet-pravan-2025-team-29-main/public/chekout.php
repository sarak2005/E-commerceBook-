<?php
require_once "../src/auth.php";
require_once "../src/db.php";



requireLogin();
$userId = currentUserId();


$sqlFindOrder = "SELECT order_id FROM orders WHERE user_id = :uid AND status = 'Pending' LIMIT 1";
$stmt = $pdo->prepare($sqlFindOrder);
$stmt->execute([':uid' => $userId]);
$order = $stmt->fetch();

if (!$order) {
    die("Aucune commande en attente.");
}

$orderId = $order['order_id'];


$sqlUpdate = "UPDATE orders SET status = 'Shipped' WHERE order_id = :oid";
$stmtUpdate = $pdo->prepare($sqlUpdate);
$stmtUpdate->execute([':oid' => $orderId]);


header("Location: orders.php");
exit;
