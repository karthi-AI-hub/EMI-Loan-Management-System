<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(false, 'Method not allowed', null, 405);
}

$customerId = (int)($_POST['customer_id'] ?? 0);
$customerName = trim($_POST['customer_name'] ?? '');
$phoneNumber = trim($_POST['phone_number'] ?? '');
$address = trim($_POST['address'] ?? '');

if ($customerId <= 0 || $customerName === '' || $phoneNumber === '') {
    send_json(false, 'Customer ID, name, and phone number are required.', null, 400);
}

$checkStmt = $conn->prepare('SELECT customer_id FROM customers WHERE customer_id = ?');
$checkStmt->bind_param('i', $customerId);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows === 0) {
    send_json(false, 'Customer not found.', null, 404);
}

$stmt = $conn->prepare('UPDATE customers SET customer_name = ?, phone_number = ?, address = ? WHERE customer_id = ?');
$stmt->bind_param('sssi', $customerName, $phoneNumber, $address, $customerId);

if ($stmt->execute()) {
    send_json(true, 'Customer updated successfully.', [
        'customer_id' => $customerId,
        'customer_name' => $customerName,
        'phone_number' => $phoneNumber,
        'address' => $address
    ]);
}

send_json(false, 'Failed to update customer: ' . $conn->error, null, 500);
