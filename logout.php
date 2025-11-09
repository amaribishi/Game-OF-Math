<?php
// logout.php
session_start();

// Fshi të gjitha variablat e session
$_SESSION = array();

// Fshi cookie-in e session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Fshi cookie-in remember nëse ekziston
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 42000, '/');
}

// Shkatërro session
session_destroy();

// Ridrejto në faqen e login
header("Location: login.php");
exit();
?>