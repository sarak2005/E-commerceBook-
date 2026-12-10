<?php

require_once "../src/auth.php";
require_once "../src/db.php";



requireLogin();
$userId = currentUserId();


$sqlOrders = "
    SELECT o.order_id, o.order_date, o.status, o.total,
           od.order_detail_id, od.book_id, od.quantity, od.unit_price,
           b.title
    FROM orders o
    LEFT JOIN order_details od ON o.order_id = od.order_id
    LEFT JOIN books b ON od.book_id = b.book_id
    WHERE o.user_id = :uid
    ORDER BY o.order_date DESC
";
$stmt = $pdo->prepare($sqlOrders);
$stmt->execute([':uid'=>$userId]);
$ordersRaw = $stmt->fetchAll();


$orders = [];
foreach ($ordersRaw as $row) {
    $oid = $row['order_id'];
    if (!isset($orders[$oid])) {
        $orders[$oid] = [
            'order_id'=>$oid,
            'order_date'=>$row['order_date'],
            'status'=>$row['status'],
            'total'=>$row['total'],
            'items'=>[]
        ];
    }
    if ($row['order_detail_id']) {
        $orders[$oid]['items'][] = [
            'title'=>$row['title'],
            'quantity'=>$row['quantity'],
            'unit_price'=>$row['unit_price']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mes commandes</title>
<link rel="stylesheet" href="assets/cart.css">
<link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>

<header class="top-bar">
   

    <nav class="user-actions">
        <a href="index.php" class="action-btn" title="Catalogue">
            <i class="fas fa-home"></i>
        </a>

        <a href="cart.php" class="action-btn" title="Panier">
            <i class="fas fa-shopping-cart"></i>
        </a>

        <a href="logout.php" class="action-btn" title="Déconnexion">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </nav>
</header>



<div class="container">
    <h1>Mes commandes</h1>

    <?php if(empty($orders)): ?>
        <p>Vous n'avez aucune commande.</p>
    <?php else: ?>
        <?php foreach($orders as $order): ?>
            <div class="order">
                <div class="order-header">
                    <div><strong>Commande #<?php echo $order['order_id']; ?></strong></div>
                    <div><?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></div>
                    <div class="status status-<?php echo $order['status']; ?>"><?php echo $order['status']; ?></div>
                </div>
                <div class="items">
                    <table>
                        <tr>
                            <th>Livre</th>
                            <th>Prix unitaire</th>
                            <th>Quantité</th>
                            <th>Sous-total</th>
                        </tr>
                        <?php foreach($order['items'] as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['title']); ?></td>
                                <td><?php echo number_format($item['unit_price'],2,',',' '); ?> DA</td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><?php echo number_format($item['unit_price']*$item['quantity'],2,',',' '); ?> DA</td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <div class="total">Total : <?php echo number_format($order['total'],2,',',' '); ?> DA</div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>









</body>
</html>
