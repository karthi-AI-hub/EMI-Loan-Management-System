<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_json(false, 'Method not allowed', null, 405);
}

$sql = "
    SELECT
        p.payment_id,
        p.loan_id,
        c.customer_name,
        p.amount,
        p.payment_date
    FROM payments p
    INNER JOIN loans l ON l.loan_id = p.loan_id
    INNER JOIN customers c ON c.customer_id = l.customer_id
    ORDER BY p.payment_date DESC, p.payment_id DESC
";

$result = $conn->query($sql);
$payments = [];

while ($row = $result->fetch_assoc()) {
    $payments[] = $row;
}

send_json(true, 'Payments fetched successfully.', $payments);
