<?php
$options = [
    'cost' => 10,
];

echo password_hash("admin", PASSWORD_DEFAULT, $options);
?>