<?php
// checkout.php
require_once 'config/database.php';
require_once 'includes/functions.php';

session_start();
check_login();

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    redirect('index.php');
}

// Calculate Total
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['qty'];
}
$tax = $subtotal * 0.1;
$total = $subtotal + $tax;

// Handle Order Placement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_order'])) {
    try {
        $pdo->beginTransaction();
        
        // 1. Create Order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')");
        $stmt->execute([$_SESSION['user_id'], $total]);
        $order_id = $pdo->lastInsertId();
        
        // 2. Insert Items
        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        
        foreach ($_SESSION['cart'] as $pid => $item) {
            $stmt_item->execute([$order_id, $pid, $item['qty'], $item['price']]);
        }
        
        $pdo->commit();
        
        // 3. Clear Cart
        unset($_SESSION['cart']);
        set_alert("Order #$order_id placed successfully!", "success");
        redirect('orders.php');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        set_alert("Order failed: " . $e->getMessage(), "danger");
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="min-h-screen pt-28 pb-12">
    <div class="container mx-auto px-6 max-w-6xl">
        <h2 class="text-3xl font-serif font-bold text-white mb-8 text-center">Secure Checkout</h2>

        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Left: Form -->
            <div class="lg:w-2/3">
                <div class="glass-panel p-8 rounded-3xl mb-8">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm">1</span>
                        Delivery Details
                    </h3>
                    
                    <form id="checkout-form" action="" method="POST" class="space-y-6">
                        <div class="grid grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-400">First Name</label>
                                <input type="text" class="w-full bg-dark-800 border border-white/10 rounded-xl py-3 px-4 text-white focus:border-primary focus:ring-1 focus:ring-primary outline-none" value="<?= explode(' ', $_SESSION['name'])[0] ?>">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-400">Last Name</label>
                                <input type="text" class="w-full bg-dark-800 border border-white/10 rounded-xl py-3 px-4 text-white focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-400">Delivery Address</label>
                            <input type="text" class="w-full bg-dark-800 border border-white/10 rounded-xl py-3 px-4 text-white focus:border-primary focus:ring-1 focus:ring-primary outline-none" placeholder="Street Address">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-400">Phone Number</label>
                            <input type="tel" class="w-full bg-dark-800 border border-white/10 rounded-xl py-3 px-4 text-white focus:border-primary focus:ring-1 focus:ring-primary outline-none" placeholder="+62">
                        </div>
                        
                        <div class="pt-6">
                             <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm">2</span>
                                Payment Method
                            </h3>
                            
                            <div class="space-y-4">
                                <label class="flex items-center gap-4 p-4 rounded-xl border border-primary bg-primary/10 cursor-pointer">
                                    <input type="radio" name="payment" checked class="text-primary focus:ring-primary bg-dark-800">
                                    <div class="flex-grow">
                                        <p class="font-bold text-white">Cash on Delivery</p>
                                        <p class="text-xs text-gray-400">Pay when you receive your food</p>
                                    </div>
                                    <i class="fas fa-money-bill-wave text-xl text-primary"></i>
                                </label>
                                
                                <label class="flex items-center gap-4 p-4 rounded-xl border border-white/10 bg-dark-800/50 opacity-60 cursor-not-allowed">
                                    <input type="radio" name="payment" disabled class="text-gray-500 bg-dark-800">
                                    <div class="flex-grow">
                                        <p class="font-bold text-gray-400">Credit Card (Coming Soon)</p>
                                        <p class="text-xs text-gray-500">Secure online payment</p>
                                    </div>
                                    <i class="fas fa-credit-card text-xl text-gray-500"></i>
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right: Summary -->
            <div class="lg:w-1/3">
                <div class="glass-panel p-8 rounded-3xl sticky top-28">
                    <h3 class="text-xl font-bold text-white mb-6">Your Order</h3>
                    
                    <ul class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                        <li class="flex justify-between items-center text-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded bg-dark-800 flex items-center justify-center text-xs text-gray-500 font-bold"><?= $item['qty'] ?>x</div>
                                <span class="text-gray-300"><?= clean($item['name']) ?></span>
                            </div>
                            <span class="text-white font-medium">$<?= number_format($item['price'] * $item['qty'], 2) ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <div class="border-t border-white/10 pt-4 space-y-2 mb-8">
                         <div class="flex justify-between text-gray-400 text-sm">
                            <span>Subtotal</span>
                            <span>$<?= number_format($subtotal, 2) ?></span>
                        </div>
                        <div class="flex justify-between text-gray-400 text-sm">
                            <span>Tax (10%)</span>
                            <span>$<?= number_format($tax, 2) ?></span>
                        </div>
                        <div class="flex justify-between text-xl font-bold text-white pt-2 border-t border-white/5 mt-2">
                            <span>Total</span>
                            <span class="text-primary">$<?= number_format($total, 2) ?></span>
                        </div>
                    </div>
                    
                    <button type="submit" name="confirm_order" form="checkout-form" class="w-full py-4 bg-gradient-to-r from-primary to-red-500 text-white font-bold rounded-xl hover:shadow-lg hover:shadow-primary/30 transition-all transform hover:-translate-y-1">
                        Confirm Order
                    </button>
                    <p class="text-center text-xs text-gray-500 mt-4 max-w-xs mx-auto">
                        By placing this order, you agree to our Terms of Service and Privacy Policy.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
