<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base_url = '/restoo';
if ($_SERVER['HTTP_HOST'] != 'localhost' && strpos($_SERVER['HTTP_HOST'], '127.0.0.1') === false) {
    $base_url = '';
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoo - Experience Dining</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#FF6B6B',
                        secondary: '#4ECDC4',
                        dark: {
                            900: '#0F0F1A',
                            800: '#1A1A2E',
                            700: '#16213E',
                        },
                        glass: {
                            100: 'rgba(255, 255, 255, 0.05)',
                            200: 'rgba(255, 255, 255, 0.1)',
                            border: 'rgba(255, 255, 255, 0.1)'
                        }
                    },
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    backgroundImage: {
                        'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                    }
                }
            }
        }
    </script>
    
    <!-- GSAP & Motion -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/split-type@0.3.3/umd/index.min.js"></script> <!-- For text animations -->

    <style>
        /* Custom Utilities not covered by Tailwind */
        body {
            background-color: #0F0F1A;
            color: #F7F7F7;
            overflow-x: hidden;
        }
        .glass-panel {
            background: rgba(26, 26, 46, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .text-stroke {
            -webkit-text-stroke: 1px rgba(255, 255, 255, 0.1);
            color: transparent;
        }
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="antialiased selection:bg-primary selection:text-white">

<!-- Moving Background Gradient -->
<div class="fixed inset-0 z-[-1] overflow-hidden pointer-events-none">
    <div class="absolute top-[-20%] left-[-10%] w-[600px] h-[600px] bg-primary/20 rounded-full blur-[120px] mix-blend-screen animate-pulse duration-1000"></div>
    <div class="absolute bottom-[-20%] right-[-10%] w-[500px] h-[500px] bg-secondary/10 rounded-full blur-[100px] mix-blend-screen"></div>
</div>

<nav id="navbar" class="fixed w-full z-50 transition-all duration-300 top-0 py-4">
    <div class="container mx-auto px-6">
        <div class="glass-panel rounded-full px-6 py-3 flex justify-between items-center shadow-lg shadow-black/10">
            <!-- Brand -->
            <a href="<?= $base_url ?>/index.php" class="flex items-center gap-2 group">
                <div class="bg-primary/20 p-2 rounded-full group-hover:bg-primary/40 transition-colors">
                    <i class="fas fa-utensils text-primary text-xl"></i>
                </div>
                <span class="text-2xl font-bold tracking-tight font-serif text-white">RESTOO<span class="text-primary text-4xl leading-none">.</span></span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-8">
                <a href="<?= $base_url ?>/index.php" class="text-sm font-medium hover:text-primary transition-colors uppercase tracking-widest text-gray-300 hover:text-white">Home</a>
                <a href="#menu" class="text-sm font-medium hover:text-primary transition-colors uppercase tracking-widest text-gray-300 hover:text-white">Menu</a>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <a href="<?= $base_url ?>/admin/dashboard.php" class="text-sm font-medium hover:text-primary transition-colors uppercase tracking-widest text-gray-300">Dashboard</a>
                    <?php else: ?>
                        <a href="<?= $base_url ?>/orders.php" class="text-sm font-medium hover:text-primary transition-colors uppercase tracking-widest text-gray-300">Orders</a>
                        <a href="<?= $base_url ?>/cart.php" class="relative group">
                            <i class="fas fa-shopping-bag text-xl text-gray-300 group-hover:text-primary transition-colors"></i>
                            <?php 
                                $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
                                if($cart_count > 0): 
                            ?>
                            <span class="absolute -top-2 -right-2 bg-primary text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-dark-900">
                                <?= $cart_count ?>
                            </span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                    <div class="h-4 w-px bg-white/10 mx-2"></div>
                    <a href="<?= $base_url ?>/auth/logout.php" class="text-xs font-bold text-white/60 hover:text-red-400 transition-colors uppercase tracking-widest">Logout</a>
                <?php else: ?>
                    <div class="h-4 w-px bg-white/10 mx-2"></div>
                    <a href="<?= $base_url ?>/auth/login.php" class="text-sm font-medium hover:text-white transition-colors uppercase tracking-widest text-gray-300">Login</a>
                    <a href="<?= $base_url ?>/auth/register.php" class="bg-white text-dark-900 px-6 py-2 rounded-full text-sm font-bold hover:bg-primary hover:text-white transition-all duration-300 shadow-lg shadow-white/5 uppercase tracking-wide">
                        Join Us
                    </a>
                <?php endif; ?>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="md:hidden text-2xl text-white focus:outline-none">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
    
    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu" class="fixed inset-0 bg-dark-900/95 backdrop-blur-xl z-[60] transform translate-x-full transition-transform duration-500 flex flex-col items-center justify-center gap-8 md:hidden">
        <button id="close-mobile-menu" class="absolute top-8 right-8 text-4xl text-white/50 hover:text-white">
            <i class="fas fa-times"></i>
        </button>
        
        <a href="<?= $base_url ?>/index.php" class="text-3xl font-serif text-white hover:text-primary">Home</a>
        <a href="#menu" class="text-3xl font-serif text-white hover:text-primary">Menu</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="<?= $base_url ?>/orders.php" class="text-3xl font-serif text-white hover:text-primary">My Orders</a>
            <a href="<?= $base_url ?>/cart.php" class="text-3xl font-serif text-white hover:text-primary">Cart (<?= $cart_count ?? 0 ?>)</a>
            <a href="<?= $base_url ?>/auth/logout.php" class="text-xl text-red-500 mt-8">Logout</a>
        <?php else: ?>
            <a href="<?= $base_url ?>/auth/login.php" class="text-3xl font-serif text-white hover:text-primary">Login</a>
            <a href="<?= $base_url ?>/auth/register.php" class="text-3xl font-serif text-primary">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>

<div class="pt-28 container mx-auto px-6">
    <?php 
    require_once __DIR__ . '/functions.php';
    // We'll reimplement display_alert to generate Tailwind HTML
    
    // Override display_alert for Tailwind compatibility (quick fix)
    if (isset($_SESSION['alert'])) {
        $msg = $_SESSION['alert']['message'];
        $type = $_SESSION['alert']['type'];
        $color = $type == 'success' ? 'emerald' : ($type == 'danger' ? 'red' : 'blue');
        
        echo "<div class='mb-8 p-4 rounded-2xl bg-$color-500/10 border border-$color-500/20 text-$color-400 flex items-center justify-between animate-fade-in-up'>
                <span>$msg</span>
                <button onclick='this.parentElement.remove()' class='hover:text-white'><i class='fas fa-times'></i></button>
              </div>";
        unset($_SESSION['alert']);
    }
    ?>
</div>

<script>
    // GSAP Navbar Animation
    gsap.registerPlugin(ScrollTrigger);
    
    const navbar = document.querySelector('#navbar');
    let lastScroll = 0;
    
    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;
        if (currentScroll > 50) {
            navbar.classList.add('py-2');
            navbar.classList.remove('py-4');
        } else {
            navbar.classList.add('py-4');
            navbar.classList.remove('py-2');
        }
        lastScroll = currentScroll;
    });

    // Mobile Menu
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const closeBtn = document.getElementById('close-mobile-menu');
    const mobileMenu = document.getElementById('mobile-menu');

    mobileBtn.addEventListener('click', () => {
        mobileMenu.classList.remove('translate-x-full');
    });

    closeBtn.addEventListener('click', () => {
        mobileMenu.classList.add('translate-x-full');
    });
</script>
