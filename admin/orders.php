
<?php

include "../components/connection.php";

$orders_data = $connection->query("SELECT * FROM orders ORDER BY order_date DESC, id DESC");

function e($value){
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders | San Taw Chein</title>
    <link rel="icon" href="../images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell">
        <?php include "components/sidebar.php"; ?>
        <div class="admin__main">
            <?php include "components/topbar.php"; ?>
            <main class="admin__content">
                <div class="panel">
                    <div class="panel__head">
                        <h3>customer orders</h3>
                    </div>
                    <div class="panel__body flush">
                        <table class="admin__table">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>username</th>
                                    <th>email</th>
                                    <th>product name</th>
                                    <th>quantity</th>
                                    <th>total price</th>
                                    <th>order date</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if ($orders_data && $orders_data->num_rows > 0): ?>

                                    <?php $no = 1; ?>
                                    <?php while ($order = $orders_data->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>

                                            <td>
                                                <?php echo e($order['username']); ?>
                                            </td>

                                            <td style="text-transform:none;">
                                                <?php echo e($order['email']); ?>
                                            </td>

                                            <td>
                                                <?php echo e($order['product_name']); ?>
                                            </td>

                                            <td>
                                                <?php echo (int)$order['quantity']; ?>
                                            </td>

                                            <td>
                                                $<?php echo number_format((float)$order['total_price'], 2); ?>
                                            </td>

                                            <td style="text-transform:none;">
                                                <?php echo e($order['order_date']); ?>
                                            </td>
                                        </tr>

                                    <?php endwhile; ?>
                                <?php else: ?>

                                    <tr>
                                        <td colspan="7" style="text-align:center; padding:2rem;">
                                            No orders found
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>

            <?php include "components/footer.php"; ?>
        </div>
    </div>
    <?php include "components/js.php"; ?>
</body>

</html>