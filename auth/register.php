<?php
// auth/register.php
require_once '../config/database.php';
require_once '../includes/functions.php'; // Will be included in header, but needed for processing logic before header

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = clean($_POST['name']);
    $email = clean($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        set_alert("All fields are required", "danger");
    } elseif ($password !== $confirm_password) {
        set_alert("Passwords do not match", "danger");
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            set_alert("Email already registered", "warning");
        } else {
            // Create User
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            
            if ($stmt->execute([$name, $email, $hashed_password])) {
                set_alert("Registration successful! Please login.", "success");
                redirect('login.php');
            } else {
                set_alert("Something went wrong", "danger");
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Restoo</title>
    <!-- We include header manually or rely on full page structure if header.php includes session_start -->
    <!-- Ideally, separation logic and view. For simplicity here: -->
</head>
<!-- Re-using header structure for consistent design -->
<?php include '../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="glass-card p-5 mt-5">
            <h2 class="text-center mb-4 font-weight-bold">Create Account</h2>
            
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label text-muted">Full Name</label>
                    <input type="text" name="name" class="form-control bg-transparent text-white" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-muted">Email Address</label>
                    <input type="email" name="email" class="form-control bg-transparent text-white" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-muted">Password</label>
                    <input type="password" name="password" class="form-control bg-transparent text-white" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label text-muted">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control bg-transparent text-white" required>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary-custom">Register Now</button>
                </div>
                
                <div class="text-center mt-3">
                    <small>Already have an account? <a href="login.php" class="text-decoration-none text-info">Login here</a></small>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
