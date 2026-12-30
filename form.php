<?php

require_once __DIR__ . '/frostella_admin/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validate empty fields
    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        header('Location: contact.php?error=1');
        exit;
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: contact.php?error=2');
        exit;
    }

    try {

        // PDO Prepared Statement
        $sql = "INSERT INTO customers (name, email, phone, message)
                VALUES (:name, :email, :phone, :message)";

        $stmt = $pdo->prepare($sql);

        // Execute query
        $result = $stmt->execute([
            ':name'    => $name,
            ':email'   => $email,
            ':phone'   => $phone,
            ':message' => $message
        ]);

        if ($result) {
            header('Location: contact.php?success=1');
            exit;
        } else {
            header('Location: contact.php?error=1');
            exit;
        }

    } catch (PDOException $e) {

        error_log("Contact Form Error: " . $e->getMessage());

        header('Location: contact.php?error=1');
        exit;
    }

} else {

    header('Location: index.php');
    exit;
}