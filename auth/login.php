<?php
// auth/login.php
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = clean($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        set_alert("Email and password required", "danger");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            set_alert("Welcome back, " . $user['name'] . "!", "success");

            if ($user['role'] == 'admin') {
                redirect('../admin/dashboard.php');
            } else {
                redirect('../index.php');
            }
        } else {
            set_alert("Invalid credentials", "danger");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Restoo</title>
</head>
<?php include '../includes/header.php'; ?>

<div class="min-h-screen flex items-center justify-center relative overflow-hidden -mt-20 pt-20">
    <!-- Background Elements -->
    <div class="absolute inset-0 z-[-1]">
        <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?q=80&w=1920&auto=format&fit=crop" class="w-full h-full object-cover opacity-20" alt="Background">
        <div class="absolute inset-0 bg-dark-900/80 backdrop-blur-sm"></div>
    </div>

    <div class="container mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
        <!-- Left Side: Text -->
        <div class="hidden md:block space-y-6" id="login-visuals">
             <h2 class="text-5xl font-serif font-bold text-white leading-tight">
                Welcome Back to <br> <span class="text-primary">Fine Dining.</span>
            </h2>
            <p class="text-gray-400 text-lg">
                Log in to access your exclusive menu, order history, and premium reservations.
            </p>
            <div class="flex gap-4">
                <div class="w-16 h-16 rounded-2xl bg-white/5 flex items-center justify-center border border-white/10">
                    <i class="fas fa-utensils text-2xl text-primary"></i>
                </div>
                 <div class="w-16 h-16 rounded-2xl bg-white/5 flex items-center justify-center border border-white/10">
                    <i class="fas fa-wine-glass text-2xl text-secondary"></i>
                </div>
            </div>
        </div>

        <!-- Right Side: Form -->
        <div class="glass-panel p-8 md:p-12 rounded-3xl" id="login-form">
            <h3 class="text-3xl font-bold text-white mb-2">Sign In</h3>
            <p class="text-gray-400 mb-8 text-sm">Enter your details to continue</p>
            
            <form action="" method="POST" class="space-y-6">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-400 ml-1">Email Address</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="email" name="email" required 
                               class="w-full bg-dark-800/50 border border-white/10 rounded-xl py-4 pl-12 pr-4 text-white focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all placeholder-gray-600"
                               placeholder="john@example.com">
                    </div>
                </div>
                
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <label class="text-sm font-medium text-gray-400 ml-1">Password</label>
                        <a href="#" class="text-xs text-primary hover:text-white transition-colors">Forgot Password?</a>
                    </div>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="password" name="password" required 
                               class="w-full bg-dark-800/50 border border-white/10 rounded-xl py-4 pl-12 pr-4 text-white focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all placeholder-gray-600"
                               placeholder="••••••••">
                    </div>
                </div>
                
                <button type="submit" class="w-full py-4 bg-primary rounded-xl text-white font-bold hover:bg-white hover:text-dark-900 transition-all duration-300 shadow-lg shadow-primary/20">
                    Sign In
                </button>
                
                <div class="text-center pt-4">
                    <p class="text-gray-400 text-sm">
                        Don't have an account? 
                        <a href="register.php" class="text-primary font-bold hover:text-white transition-colors">Create one</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    gsap.from('#login-visuals > *', {
        opacity: 0,
        x: -50,
        stagger: 0.1,
        duration: 0.8,
        ease: 'power2.out'
    });
    
    gsap.from('#login-form', {
        opacity: 0,
        x: 50,
        duration: 0.8,
        ease: 'power2.out',
        delay: 0.2
    });
</script>

<?php include '../includes/footer.php'; ?>
