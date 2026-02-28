<?php
// index.php
require_once 'config/database.php';
require_once 'includes/functions.php';

session_start();

// Fetch Categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

// Fetch Products
$where = "WHERE is_available = 1";
$params = [];
$cat_filter = null;
if (isset($_GET['category']) && !empty($_GET['category'])) {
    $cat_filter = clean($_GET['category']);
    $where .= " AND category_id = ?";
    $params[] = $cat_filter;
}
$stmt = $pdo->prepare("SELECT * FROM products $where ORDER BY id DESC");
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="relative min-h-[85vh] flex items-center justify-center overflow-hidden -mt-24 pt-24">
    <!-- Hero Background Image with Overlay -->
    <div class="absolute inset-0 z-[-2]">
         <!-- Using a high quality Unsplash Placeholder for Restaurant vibes -->
         <img src="https://images.unsplash.com/photo-1514362545857-3bc16549766b?q=80&w=1920&auto=format&fit=crop" 
              class="w-full h-full object-cover opacity-40 scale-110" id="hero-img" alt="Background">
         <div class="absolute inset-0 bg-gradient-to-t from-dark-900 via-dark-900/80 to-transparent"></div>
         <div class="absolute inset-0 bg-gradient-to-r from-dark-900 via-dark-900/50 to-transparent"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10 grid md:grid-cols-2 gap-12 items-center">
        <div class="space-y-8" id="hero-text">
            <div class="inline-block">
                <span class="py-2 px-4 rounded-full border border-primary/30 bg-primary/10 text-primary text-sm font-bold tracking-widest uppercase mb-4 inline-block">
                    The Culinary Future
                </span>
            </div>
            <h1 class="text-5xl md:text-7xl lg:text-8xl font-serif font-bold leading-[0.9] text-white">
                Taste the <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">Extraordinary</span>
            </h1>
            <p class="text-gray-400 text-lg md:text-xl max-w-md leading-relaxed">
                Experience a symphony of flavors crafted with passion. Order premium dishes instantly from your device.
            </p>
            <div class="flex flex-wrap gap-4 pt-4">
                <a href="#menu" class="group relative px-8 py-4 bg-primary text-white rounded-full font-bold overflow-hidden">
                    <div class="absolute inset-0 w-full h-full bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                    <span class="relative">Explore Menu</span>
                </a>
                <a href="<?= isset($_SESSION['user_id']) ? 'orders.php' : 'auth/login.php' ?>" class="px-8 py-4 border border-white/20 hover:bg-white/10 rounded-full font-bold text-white transition-all">
                    <?= isset($_SESSION['user_id']) ? 'My Orders' : 'Sign In' ?>
                </a>
            </div>
            
            <div class="flex items-center gap-8 pt-8 border-t border-white/10">
                <div>
                    <h4 class="text-3xl font-bold text-white">15+</h4>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Years Exp.</p>
                </div>
                <div>
                    <h4 class="text-3xl font-bold text-white">20k+</h4>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Happy Eaters</p>
                </div>
                 <div>
                    <h4 class="text-3xl font-bold text-white">4.9</h4>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Rating</p>
                </div>
            </div>
        </div>
        
        <!-- Interactive 3D/Floating Elements (Visual only) -->
        <div class="hidden md:block relative h-[600px] w-full" id="hero-visuals">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] rounded-full border border-white/10 animate-[spin_30s_linear_infinite]"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[550px] h-[550px] rounded-full border border-white/5 animate-[spin_40s_linear_infinite_reverse]"></div>
            
            <!-- Floating Cards -->
            <div class="absolute top-20 right-10 glass-panel p-4 rounded-2xl flex items-center gap-4 w-64 floating-card" style="animation-delay: 0s;">
                <div class="w-12 h-12 bg-orange-500/20 rounded-full flex items-center justify-center text-orange-500">
                    <i class="fas fa-star"></i>
                </div>
                <div>
                    <h5 class="font-bold">Top Rated</h5>
                    <p class="text-xs text-gray-400">Best in Town</p>
                </div>
            </div>
            
             <div class="absolute bottom-40 left-0 glass-panel p-4 rounded-2xl flex items-center gap-4 w-64 floating-card" style="animation-delay: 1.5s;">
                <div class="w-12 h-12 bg-green-500/20 rounded-full flex items-center justify-center text-green-500">
                    <i class="fas fa-leaf"></i>
                </div>
                <div>
                    <h5 class="font-bold">Fresh Food</h5>
                    <p class="text-xs text-gray-400">Organic & Local</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Menu Section -->
<section id="menu" class="py-24 relative">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16 space-y-4" id="menu-header">
            <span class="text-primary tracking-widest uppercase font-bold text-sm">Our Selection</span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-white">Curated Menu</h2>
            <div class="w-24 h-1 bg-gradient-to-r from-primary to-secondary mx-auto rounded-full"></div>
        </div>

        <!-- Filter Buttons -->
        <div class="flex flex-wrap justify-center gap-4 mb-16" id="category-filters">
            <a href="index.php?#menu" 
               class="px-6 py-2 rounded-full border transition-all duration-300 <?= !$cat_filter ? 'bg-white text-dark-900 border-white' : 'border-white/20 text-gray-400 hover:border-white hover:text-white' ?>">
               All
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="index.php?category=<?= $cat['id'] ?>#menu" 
                   class="px-6 py-2 rounded-full border transition-all duration-300 <?= ($cat_filter == $cat['id']) ? 'bg-white text-dark-900 border-white' : 'border-white/20 text-gray-400 hover:border-white hover:text-white' ?>">
                   <?= clean($cat['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $index => $prod): ?>
                <div class="group glass-panel rounded-3xl overflow-hidden relative hover:border-primary/50 transition-all duration-500 product-card opacity-0 translate-y-8">
                    <!-- Image -->
                    <div class="h-64 overflow-hidden relative">
                        <?php if($prod['image']): ?>
                            <img src="uploads/<?= $prod['image'] ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="<?= clean($prod['name']) ?>">
                        <?php else: ?>
                            <div class="w-full h-full bg-dark-800 flex items-center justify-center">
                                <i class="fas fa-image text-4xl text-white/20"></i>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Overlay Actions -->
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-2">
                             <!-- Quick View (just conceptual) -->
                             <button class="w-10 h-10 rounded-full bg-white text-dark-900 flex items-center justify-center hover:bg-primary hover:text-white transition-colors">
                                <i class="fas fa-eye"></i>
                             </button>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                             <div class="text-xs font-bold text-primary tracking-wider uppercase mb-1">
                                 <!-- Category Name Fetch (Lazy way for now or could join in SQL) -->
                                 RESTOO
                             </div>
                             <span class="font-serif text-xl font-bold text-white">$<?= number_format($prod['price'], 2) ?></span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-white mb-2 leading-tight"><?= clean($prod['name']) ?></h3>
                        <p class="text-sm text-gray-400 mb-6 line-clamp-2"><?= clean($prod['description']) ?></p>
                        
                        <form action="cart.php" method="POST" class="grid">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?= $prod['id'] ?>">
                            <input type="hidden" name="name" value="<?= clean($prod['name']) ?>">
                            <input type="hidden" name="price" value="<?= $prod['price'] ?>">
                            
                            <button type="submit" class="w-full py-3 rounded-xl bg-white/5 border border-white/10 text-white font-bold hover:bg-primary hover:border-primary transition-all flex items-center justify-center gap-2 group-btn">
                                <span>Add to Cart</span>
                                <i class="fas fa-arrow-right -rotate-45 group-btn-hover:rotate-0 transition-transform"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full py-20 text-center text-gray-400">
                    <p class="text-2xl font-serif">Sorry, we are out of stock in this category.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Modern Footer -->
<footer class="bg-black/40 border-t border-white/5 pt-20 pb-10">
    <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-12 mb-16">
            <div class="col-span-1 md:col-span-2">
                <a href="#" class="text-3xl font-bold font-serif text-white mb-6 block">RESTOO.</a>
                <p class="text-gray-400 max-w-sm">
                    Reimagining the dining experience with technology and design. 
                    Premium quality food, delivered with a modern touch.
                </p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6">Quick Links</h4>
                <ul class="space-y-4 text-gray-400">
                    <li><a href="#" class="hover:text-primary transition-colors">About Us</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Our Menu</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Reservation</a></li>
                </ul>
            </div>
             <div>
                <h4 class="text-white font-bold mb-6">Contact</h4>
                <ul class="space-y-4 text-gray-400">
                    <li>hello@restoo.com</li>
                    <li>+62 812 3456 7890</li>
                    <li>Jakarta, Indonesia</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/5 pt-8 text-center text-gray-500 text-sm">
            &copy; <?= date('Y') ?> Restoo Inc. Designed by Senior Designer.
        </div>
    </div>
</footer>

<script>
    // GSAP Animations
    
    // Split Text setup for Hero
    const heroTitle = new SplitType('#hero-text h1', { types: 'chars' });
    
    gsap.from(heroTitle.chars, {
        opacity: 0,
        y: 100,
        rotateY: 10,
        stagger: 0.05,
        duration: 1,
        ease: 'back.out(1.7)',
        delay: 0.5
    });
    
    gsap.from('#hero-text p, #hero-text a, #hero-text div', {
        opacity: 0,
        y: 20,
        stagger: 0.1,
        duration: 0.8,
        delay: 1.2
    });

    // Parallax visual
    gsap.to('#hero-img', {
        scale: 1,
        scrollTrigger: {
            trigger: 'body',
            start: 'top top',
            end: 'bottom top',
            scrub: true
        }
    });

    // Floating cards animation
    gsap.to('.floating-card', {
        y: -20,
        duration: 2,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut',
        stagger: 1
    });

    // Product Grid Stagger
    gsap.to('.product-card', {
        scrollTrigger: {
            trigger: '#menu',
            start: 'top center'
        },
        opacity: 1,
        y: 0,
        duration: 0.8,
        stagger: 0.1,
        ease: 'power2.out'
    });
</script>

<!-- Close Body from Header -->
</body>
</html>
