<?php
session_start();

$correct_user = 'hello';
$correct_pass = 'password';
$login_error = '';

if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_unset();
    session_destroy();
    if (isset($_COOKIE['remember_user'])) {
        setcookie('remember_user', '', time() - 3600, "/");
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (!isset($_SESSION['loggedin']) && isset($_COOKIE['remember_user'])) {
    if ($_COOKIE['remember_user'] === $correct_user) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $correct_user;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $correct_user && $password === $correct_pass) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;

        if (isset($_POST['remember_me'])) {
            setcookie('remember_user', $username, time() + (86400 * 30), "/");
        } else {
            if (isset($_COOKIE['remember_user'])) {
                setcookie('remember_user', '', time() - 3600, "/");
            }
        }

        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        $login_error = 'Invalid username or password.';
    }
}

include 'login_view.php';