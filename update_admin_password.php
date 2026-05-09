<?php
$conn = mysqli_connect('localhost', 'root', '', 'krishidisha', 3307);
if (!$conn) {
    echo 'DB FAIL: ' . mysqli_connect_error() . PHP_EOL;
    exit(1);
}
$hash = '$2y$10$MXL4p7q67JX4U0mk5NL2v.vkDAzRtDA/H3ZKBEE5gYyR5uK4VaMyy';
$result = mysqli_query($conn, "UPDATE users SET password = '$hash' WHERE email = 'admin@example.com'");
if (!$result) {
    echo 'UPDATE FAIL: ' . mysqli_error($conn) . PHP_EOL;
    exit(1);
}
echo 'UPDATED ' . mysqli_affected_rows($conn) . ' row(s)' . PHP_EOL;
