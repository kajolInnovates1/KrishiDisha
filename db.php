<?php
session_start();

$DB_HOST = 'localhost';
$DB_PORT = 3307;
$DB_NAME = 'krishidisha';
$DB_USER = 'root';
$DB_PASS = '';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

function sanitize($value)
{
    global $conn;
    return htmlspecialchars(mysqli_real_escape_string($conn, trim($value)));
}

function isLoggedIn()
{
    return isset($_SESSION['user']);
}

function isAdmin()
{
    return isLoggedIn() && $_SESSION['user']['role'] === 'admin';
}

function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin()
{
    if (!isAdmin()) {
        header('Location: ../login.php');
        exit;
    }
}
