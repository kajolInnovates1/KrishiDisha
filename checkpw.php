<?php
$hash = '$2y$10$QmUgvxceRbS5B9h9vyqTn.bIWnQgjkQUnhof0cG0xJYTCN3Zq3k8S';
if (password_verify('admin123', $hash)) {
    echo 'MATCH';
} else {
    echo 'NO MATCH';
}
