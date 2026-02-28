<?php
// orders.php
require_once 'config/database.php';
require_once 'includes/functions.php';

session_start();
check_login();

// Fetch User Orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<div class="min-h-screen pt-28 pb-12">
    <div class="container mx-auto px-6 max-w-4xl">
        <header class="mb-10 text-center">
            <h2 class="text-4xl font-serif font-bold text-white mb-2">My Orders</h2>
            <p class="text-gray-400">Track your past dining experiences</p>
        </header>
        
        <?php if (count($orders) > 0): ?>
            <div class="space-y-6">
                <?php foreach ($orders as $index => $order): ?>
                <div class="glass-panel p-6 rounded-3xl relative overflow-hidden order-card opacity-0 translate-y-4">
                    <!-- Status Strip -->
                    <div class="absolute left-0 top-0 bottom-0 w-1 
                        <?= $order['status'] == 'completed' ? 'bg-green-500' : ($order['status'] == 'pending' ? 'bg-yellow-500' : 'bg-red-500') ?>">
                    </div>
                
                    <div class="flex flex-col md:flex-row justify-between md:items-center mb-6 pl-4">
                        <div>
                            <div class="flex items-center gap-3 mb-1">
                                <h3 class="text-xl font-bold text-white">Order #<?= $order['id'] ?></h3>
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                    <?= $order['status'] == 'completed' ? 'bg-green-500/10 text-green-500' : ($order['status'] == 'pending' ? 'bg-yellow-500/10 text-yellow-500' : 'bg-red-500/10 text-red-500') ?>">
                                    <?= $order['status'] ?>
                                </span>
                            </div>
                            <p class="text-sm text-gray-400">
                                <i class="far fa-calendar-alt mr-2"></i>
                                <?= date('F d, Y \a\t H:i', strtotime($order['created_at'])) ?>
                            </p>
                        </div>
                        <div class="mt-4 md:mt-0 text-right">
                             <p class="text-xs text-gray-500 uppercase tracking-wide">Total Amount</p>
                             <p class="text-2xl font-serif font-bold text-primary">$<?= number_format($order['total_amount'], 2) ?></p>
                        </div>
                    </div>
                    
                    <div class="pl-4 border-t border-white/5 pt-4">
                        <div class="grid md:grid-cols-2 gap-4">
                            <?php 
                            $stmt_items = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                            $stmt_items->execute([$order['id']]);
                            $items = $stmt_items->fetchAll();
                            foreach ($items as $item):
                            ?>
                            <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition-colors">
                                <div class="w-12 h-12 rounded-lg bg-dark-800 overflow-hidden flex-shrink-0">
                                    <?php if($item['image']): ?>
                                        <img src="uploads/<?= $item['image'] ?>" class="w-full h-full object-cover" alt="">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center text-gray-600"><i class="fas fa-utensils"></i></div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-grow">
                                    <p class="text-white font-medium text-sm"><?= clean($item['name']) ?></p>
                                    <p class="text-xs text-gray-500">Qty: <?= $item['quantity'] ?></p>
                                </div>
                                <p class="text-white font-bold text-sm">$<?= number_format($item['price'], 2) ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="glass-panel p-12 text-center rounded-3xl">
                <div class="w-20 h-20 bg-dark-800 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-600">
                    <i class="fas fa-receipt text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">No Past Orders</h3>
                <p class="text-gray-400 mb-8">You haven't ordered anything yet. Hungry?</p>
                <a href="index.php" class="inline-block px-8 py-3 bg-primary text-white font-bold rounded-full hover:bg-white hover:text-dark-900 transition-all">
                    Browse Menu
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    gsap.from('.order-card', {
        y: 20,
        opacity: 0,
        stagger: 0.1,
        duration: 0.8,
        ease: 'power2.out'
    });
</script>

<?php include 'includes/footer.php'; ?>
