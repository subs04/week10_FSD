<?php
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => false   // set true if using HTTPS
]);

session_start();
?>