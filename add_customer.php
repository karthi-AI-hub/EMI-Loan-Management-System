<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(false, 'Method not allowed', null, 405);
}

$customerName = trim($_POST['customer_name'] ?? '');
$phoneNumber = trim($_POST['phone_number'] ?? '');
$address = trim($_POST['address'] ?? '');

if ($customerName === '' || $phoneNumber === '') {
    send_json(false, 'Customer name and phone number are required.', null, 400);
}

$stmt = $conn->prepare('INSERT INTO customers (customer_name, phone_number, address) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $customerName, $phoneNumber, $address);

if ($stmt->execute()) {
    send_json(true, 'Customer added successfully.', [
        'customer_id' => $stmt->insert_id,
        'customer_name' => $customerName,
        'phone_number' => $phoneNumber,
        'address' => $address
    ]);
}

send_json(false, 'Failed to add customer: ' . $conn->error, null, 500);
