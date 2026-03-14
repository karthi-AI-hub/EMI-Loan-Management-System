<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_json(false, 'Method not allowed', null, 405);
}

$sql = 'SELECT customer_id, customer_name, phone_number, address FROM customers ORDER BY customer_id ASC';
$result = $conn->query($sql);

$customers = [];
while ($row = $result->fetch_assoc()) {
    $customers[] = $row;
}

send_json(true, 'Customers fetched successfully.', $customers);
