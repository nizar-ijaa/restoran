<?php
// admin/orders.php
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();
check_admin();

// Update Status
if (isset($_POST['update_status'])) {
    $order_id = clean($_POST['order_id']);
    $status = clean($_POST['status']);
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if ($stmt->execute([$status, $order_id])) {
        set_alert("Order status updated!", "success");
    } else {
        set_alert("Update failed", "danger");
    }
    redirect('orders.php');
}

// Fetch All Orders
$sql = "SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC";
$orders = $pdo->query($sql)->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-4">
    <h2 class="mb-4">Manage Orders</h2>

    <div class="glass-card p-4">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0" style="background: transparent;">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td><?= clean($order['user_name']) ?></td>
                        <td>$<?= number_format($order['total_amount'], 2) ?></td>
                        <td>
                            <form action="" method="POST" class="d-flex align-items-center">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <select name="status" class="form-select form-select-sm bg-dark text-white border-secondary me-2" onchange="this.form.submit()">
                                    <option value="pending" <?= $order['status']=='pending'?'selected':'' ?>>Pending</option>
                                    <option value="completed" <?= $order['status']=='completed'?'selected':'' ?>>Completed</option>
                                    <option value="cancelled" <?= $order['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
                                </select>
                            </form>
                        </td>
                        <td><?= date('M d, Y H:i', strtotime($order['created_at'])) ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#orderModal<?= $order['id'] ?>">
                                View Items
                            </button>
                        </td>
                    </tr>

                    <!-- Order Details Modal -->
                    <div class="modal fade" id="orderModal<?= $order['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content bg-dark text-white border-secondary">
                                <div class="modal-header border-secondary">
                                    <h5 class="modal-title">Order #<?= $order['id'] ?> Details</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <h6>Customer: <?= clean($order['user_name']) ?></h6>
                                    <hr class="border-secondary">
                                    <ul class="list-group list-group-flush bg-transparent">
                                        <?php
                                            // Fetch Items directly here (a bit n+1 but okay for limited admin view)
                                            $stmt_items = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                                            $stmt_items->execute([$order['id']]);
                                            $items = $stmt_items->fetchAll();
                                            
                                            foreach ($items as $item):
                                        ?>
                                        <li class="list-group-item bg-transparent text-white d-flex justify-content-between">
                                            <span><?= $item['quantity'] ?>x <?= clean($item['name']) ?></span>
                                            <span>$<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <hr class="border-secondary">
                                    <h5 class="text-end text-success">Total: $<?= number_format($order['total_amount'], 2) ?></h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
