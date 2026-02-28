<?php
// cart.php
require_once 'config/database.php';
require_once 'includes/functions.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    
    if ($_POST['action'] == 'add') {
        $id = $_POST['product_id'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $qty = 1;

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] += 1;
        } else {
            $_SESSION['cart'][$id] = [
                'name' => $name,
                'price' => $price,
                'qty' => $qty
            ];
        }
        set_alert("Added to cart", "success");
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
    
    if ($_POST['action'] == 'update') {
        foreach ($_POST['qty'] as $id => $qty) {
            if ($qty <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id]['qty'] = $qty;
            }
        }
        set_alert("Cart updated", "blue");
    }
    
    if ($_POST['action'] == 'remove') {
        $id = $_POST['product_id'];
        unset($_SESSION['cart'][$id]);
        set_alert("Item removed", "danger");
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="min-h-screen pt-28 pb-12">
    <div class="container mx-auto px-6 max-w-5xl">
        <h2 class="text-4xl font-serif font-bold text-white mb-8">Shopping Bag <span class="text-primary">.</span></h2>

        <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items -->
                <div class="lg:w-2/3">
                    <form action="cart.php" method="POST" id="cart-form">
                        <input type="hidden" name="action" value="update">
                        <div class="space-y-4">
                            <?php 
                            $total = 0;
                            foreach ($_SESSION['cart'] as $id => $item): 
                                $subtotal = $item['price'] * $item['qty'];
                                $total += $subtotal;
                            ?>
                            <div class="glass-panel p-4 rounded-3xl flex items-center gap-4 cart-item">
                                <!-- Placeholder Image since cart session doesn't store image path currently, optimizing would require fetching it or storing it -->
                                <div class="w-20 h-20 bg-dark-800 rounded-xl flex items-center justify-center text-gray-600 flex-shrink-0">
                                    <i class="fas fa-utensils text-2xl"></i>
                                </div>
                                
                                <div class="flex-grow">
                                    <h5 class="text-lg font-bold text-white"><?= clean($item['name']) ?></h5>
                                    <p class="text-primary font-bold">$<?= number_format($item['price'], 2) ?></p>
                                </div>
                                
                                <div class="flex items-center gap-3 bg-dark-900/50 rounded-full px-3 py-1 border border-white/5">
                                    <button type="button" onclick="document.getElementById('qty-<?= $id ?>').stepDown()" class="w-6 h-6 rounded-full bg-white/5 hover:bg-white/20 text-white flex items-center justify-center text-xs transition-colors">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" id="qty-<?= $id ?>" name="qty[<?= $id ?>]" value="<?= $item['qty'] ?>" class="w-8 bg-transparent text-center text-white text-sm font-bold focus:outline-none hide-scrollbar">
                                    <button type="button" onclick="document.getElementById('qty-<?= $id ?>').stepUp()" class="w-6 h-6 rounded-full bg-white/5 hover:bg-white/20 text-white flex items-center justify-center text-xs transition-colors">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                
                                <div class="text-right min-w-[80px]">
                                    <p class="font-bold text-white mb-1">$<?= number_format($subtotal, 2) ?></p>
                                     <button type="submit" name="action" value="remove_item_<?= $id ?>" form="remove-form-<?= $id ?>" class="text-xs text-red-400 hover:text-red-300 transition-colors">
                                        Remove
                                     </button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </form>
                    
                     <!-- Hidden delete forms -->
                    <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                        <form id="remove-form-<?= $id ?>" action="cart.php" method="POST" class="hidden">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="product_id" value="<?= $id ?>">
                        </form>
                    <?php endforeach; ?>
                    
                    <div class="mt-6 flex justify-between">
                         <a href="index.php" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2">
                            <i class="fas fa-arrow-left"></i> Continue Ordering
                         </a>
                         <button type="submit" form="cart-form" class="text-primary hover:text-white transition-colors font-bold">
                            Update Cart
                         </button>
                    </div>
                </div>

                <!-- Summary -->
                <div class="lg:w-1/3">
                    <div class="glass-panel p-8 rounded-3xl sticky top-28">
                        <h3 class="text-xl font-bold text-white mb-6">Order Summary</h3>
                        
                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between text-gray-400">
                                <span>Subtotal</span>
                                <span>$<?= number_format($total, 2) ?></span>
                            </div>
                            <div class="flex justify-between text-gray-400">
                                <span>Tax (10%)</span>
                                <span>$<?= number_format($total * 0.1, 2) ?></span>
                            </div>
                            <div class="h-px bg-white/10 my-4"></div>
                            <div class="flex justify-between text-xl font-bold text-white">
                                <span>Total</span>
                                <span class="text-primary">$<?= number_format($total * 1.1, 2) ?></span>
                            </div>
                        </div>
                        
                        <a href="checkout.php" class="block w-full py-4 bg-primary text-white text-center font-bold rounded-xl hover:bg-white hover:text-dark-900 transition-all shadow-lg shadow-primary/20">
                            Proceed to Checkout
                        </a>
                        
                        <p class="text-center text-xs text-gray-500 mt-4">
                            <i class="fas fa-lock mr-1"></i> Secure Checkout
                        </p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="glass-panel p-16 text-center rounded-3xl max-w-2xl mx-auto">
                <div class="w-24 h-24 bg-dark-800 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-600 animate-pulse">
                    <i class="fas fa-shopping-basket text-4xl"></i>
                </div>
                <h3 class="text-3xl font-serif font-bold text-white mb-4">Your bag is empty</h3>
                <p class="text-gray-400 mb-8 max-w-md mx-auto">Looks like you haven't made your choice yet. Explore our menu to find something delicious.</p>
                <a href="index.php" class="inline-block px-10 py-4 bg-primary text-white font-bold rounded-full hover:bg-white hover:text-dark-900 transition-all shadow-lg shadow-primary/10">
                    Start Ordering
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    gsap.from('.cart-item', {
        x: -20,
        opacity: 0,
        stagger: 0.1,
        duration: 0.5
    });
</script>

<?php include 'includes/footer.php'; ?>
