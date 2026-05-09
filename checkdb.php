<?php
$conn = mysqli_connect('localhost', 'root', '', 'krishidisha', 3307);
if (!$conn) {
    echo 'DB FAIL: ' . mysqli_connect_error() . PHP_EOL;
    exit(1);
}
$result = mysqli_query($conn, "SELECT email,password FROM users WHERE email = 'admin@example.com' LIMIT 1");
if (!$result) {
    echo 'QUERY FAIL: ' . mysqli_error($conn) . PHP_EOL;
    exit(1);
}
$row = mysqli_fetch_assoc($result);
if (!$row) {
    echo 'NO ADMIN' . PHP_EOL;
    exit(1);
}
echo 'FOUND: ' . $row['email'] . PHP_EOL;
echo 'PASSHASH: ' . $row['password'] . PHP_EOL;
