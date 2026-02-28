<?php
// includes/functions.php

function clean($data) {
    global $pdo;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function set_alert($message, $type = 'success') {
    $_SESSION['alert'] = [
        'message' => $message,
        'type' => $type
    ];
}

function display_alert() {
    if (isset($_SESSION['alert'])) {
        $message = $_SESSION['alert']['message'];
        $type = $_SESSION['alert']['type']; // success, danger, warning, info
        
        echo '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
                ' . $message . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
        unset($_SESSION['alert']);
    }
}

function check_login() {
    if (!isset($_SESSION['user_id'])) {
        redirect('/restoo/auth/login.php');
    }
}

function check_admin() {
    check_login();
    if ($_SESSION['role'] !== 'admin') {
        redirect('/restoo/index.php');
    }
}
?>
