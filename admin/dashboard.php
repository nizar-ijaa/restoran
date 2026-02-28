<?php
// admin/dashboard.php
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();
check_admin();

// Fetch Stats
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status='completed'")->fetchColumn();

// Fetch Recent Orders
$stmt = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
$recent_orders = $stmt->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="min-h-screen pt-24 pb-12">
    <div class="container mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar / Quick Actions -->
            <div class="lg:w-1/4 space-y-6">
                <div class="glass-panel p-6 rounded-3xl" id="admin-sidebar">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-primary/20 rounded-full flex items-center justify-center text-primary">
                            <i class="fas fa-user-shield text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white">Admin Panel</h4>
                            <p class="text-xs text-gray-400">Manage your restaurant</p>
                        </div>
                    </div>
                    
                    <nav class="space-y-2">
                        <a href="dashboard.php" class="block py-3 px-4 rounded-xl bg-primary/10 text-primary font-medium border border-primary/20">
                            <i class="fas fa-chart-pie w-6"></i> Overview
                        </a>
                        <a href="categories.php" class="block py-3 px-4 rounded-xl hover:bg-white/5 text-gray-400 hover:text-white transition-colors font-medium">
                            <i class="fas fa-tags w-6"></i> Categories
                        </a>
                        <a href="products.php" class="block py-3 px-4 rounded-xl hover:bg-white/5 text-gray-400 hover:text-white transition-colors font-medium">
                            <i class="fas fa-box w-6"></i> Products
                        </a>
                        <a href="orders.php" class="block py-3 px-4 rounded-xl hover:bg-white/5 text-gray-400 hover:text-white transition-colors font-medium">
                            <i class="fas fa-receipt w-6"></i> Orders
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:w-3/4 space-y-8">
                <!-- Header -->
                <div class="flex justify-between items-end">
                    <div>
                        <h2 class="text-3xl font-serif font-bold text-white">Dashboard Overview</h2>
                        <p class="text-gray-400 mt-1">Updates for today, <?= date('d M Y') ?></p>
                    </div>
                    <button class="w-10 h-10 rounded-full bg-white/5 hover:bg-white/10 flex items-center justify-center text-white transition-colors">
                        <i class="fas fa-bell"></i>
                    </button>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4" id="stats-grid">
                    <!-- Revenue -->
                    <div class="glass-panel p-6 rounded-3xl border-t-4 border-t-green-500 relative overflow-hidden group">
                        <div class="absolute -right-4 -top-4 w-24 h-24 bg-green-500/10 rounded-full blur-xl group-hover:bg-green-500/20 transition-all"></div>
                        <p class="text-gray-400 text-xs uppercase tracking-wider font-bold mb-2">Total Revenue</p>
                        <h3 class="text-2xl font-bold text-white font-serif">$<?= number_format($total_revenue ?? 0, 2) ?></h3>
                        <div class="mt-4 flex items-center gap-2 text-green-400 text-sm">
                            <i class="fas fa-arrow-up"></i>
                            <span>+12.5%</span>
                        </div>
                    </div>

                    <!-- Orders -->
                    <div class="glass-panel p-6 rounded-3xl border-t-4 border-t-blue-500 relative overflow-hidden group">
                        <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/10 rounded-full blur-xl group-hover:bg-blue-500/20 transition-all"></div>
                        <p class="text-gray-400 text-xs uppercase tracking-wider font-bold mb-2">Total Orders</p>
                        <h3 class="text-2xl font-bold text-white font-serif"><?= $total_orders ?></h3>
                        <div class="mt-4 flex items-center gap-2 text-blue-400 text-sm">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Orders placed</span>
                        </div>
                    </div>

                    <!-- Products -->
                    <div class="glass-panel p-6 rounded-3xl border-t-4 border-t-purple-500 relative overflow-hidden group">
                        <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-500/10 rounded-full blur-xl group-hover:bg-purple-500/20 transition-all"></div>
                        <p class="text-gray-400 text-xs uppercase tracking-wider font-bold mb-2">Active Products</p>
                        <h3 class="text-2xl font-bold text-white font-serif"><?= $total_products ?></h3>
                        <div class="mt-4 flex items-center gap-2 text-purple-400 text-sm">
                            <i class="fas fa-box-open"></i>
                            <span>In menu</span>
                        </div>
                    </div>

                    <!-- Users -->
                    <div class="glass-panel p-6 rounded-3xl border-t-4 border-t-orange-500 relative overflow-hidden group">
                         <div class="absolute -right-4 -top-4 w-24 h-24 bg-orange-500/10 rounded-full blur-xl group-hover:bg-orange-500/20 transition-all"></div>
                        <p class="text-gray-400 text-xs uppercase tracking-wider font-bold mb-2">Customers</p>
                        <h3 class="text-2xl font-bold text-white font-serif"><?= $total_users ?></h3>
                        <div class="mt-4 flex items-center gap-2 text-orange-400 text-sm">
                            <i class="fas fa-users"></i>
                            <span>Registered</span>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders Table -->
                <div class="glass-panel p-8 rounded-3xl" id="recent-orders">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-white">Recent Orders</h3>
                        <a href="orders.php" class="text-sm text-primary hover:text-white transition-colors font-medium">View All</a>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-white/10 text-gray-400 text-sm">
                                    <th class="py-4 px-2 font-medium">Order ID</th>
                                    <th class="py-4 px-2 font-medium">Customer</th>
                                    <th class="py-4 px-2 font-medium">Date</th>
                                    <th class="py-4 px-2 font-medium">Amount</th>
                                    <th class="py-4 px-2 font-medium">Status</th>
                                </tr>
                            </thead>
                            <tbody class="text-white">
                                <?php foreach ($recent_orders as $order): ?>
                                <tr class="border-b border-white/5 hover:bg-white/5 transition-colors group">
                                    <td class="py-4 px-2 font-mono text-primary group-hover:text-white transition-colors">#<?= $order['id'] ?></td>
                                    <td class="py-4 px-2">
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-xs">
                                                <?= strtoupper(substr($order['user_name'], 0, 1)) ?>
                                            </div>
                                            <?= clean($order['user_name']) ?>
                                        </div>
                                    </td>
                                    <td class="py-4 px-2 text-gray-400 text-sm"><?= date('M d, H:i', strtotime($order['created_at'])) ?></td>
                                    <td class="py-4 px-2 font-medium">$<?= number_format($order['total_amount'], 2) ?></td>
                                    <td class="py-4 px-2">
                                        <?php
                                            $status_color = 'bg-yellow-500/20 text-yellow-500';
                                            if ($order['status'] == 'completed') $status_color = 'bg-green-500/20 text-green-500';
                                            if ($order['status'] == 'cancelled') $status_color = 'bg-red-500/20 text-red-500';
                                        ?>
                                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider <?= $status_color ?>">
                                            <?= $order['status'] ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    gsap.from('#admin-sidebar', { x: -50, opacity: 0, duration: 0.8, ease: 'power2.out' });
    gsap.from('#stats-grid > div', { y: 20, opacity: 0, stagger: 0.1, duration: 0.6, delay: 0.2, ease: 'back.out(1.7)' });
    gsap.from('#recent-orders', { y: 20, opacity: 0, duration: 0.6, delay: 0.6 });
</script>

<?php include '../includes/footer.php'; ?>
