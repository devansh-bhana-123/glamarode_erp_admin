<?php 

session_start();
require 'config.php';

$password = $_POST['pass'] ?? '';
$csrf = $_POST['csrf'] ?? '';

if (!isset($_SESSION['csrf']) || $_SESSION['csrf'] != $csrf) {
    header('location:login.php');
    exit;
}

if ($password === "Glamarode@Admin2026") {
    $_SESSION['admin_logged_in'] = true;
    header('location:index.php');
    exit;
} else {
    header('location:login.php');
    exit;
}