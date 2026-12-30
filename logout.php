<?php
session_start();

// Clear customer session
unset(
    $_SESSION['customer_id'],
    $_SESSION['customer_name'],
    $_SESSION['customer_email']
);

// Redirect to login
header("Location: login.php");
exit;