<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(false, 'Method not allowed', null, 405);
}

$loanId = (int)($_POST['loan_id'] ?? 0);
$amount = (float)($_POST['amount'] ?? 0);
$paymentDateRaw = trim($_POST['payment_date'] ?? '');

if ($loanId <= 0 || $amount <= 0) {
    send_json(false, 'Loan and payment amount are required.', null, 400);
}

if ($paymentDateRaw === '') {
    $paymentDateRaw = date('Y-m-d');
}

$paymentDate = DateTime::createFromFormat('Y-m-d', $paymentDateRaw);
if (!$paymentDate || $paymentDate->format('Y-m-d') !== $paymentDateRaw) {
    send_json(false, 'Payment date must be in YYYY-MM-DD format.', null, 400);
}

$loanCheck = $conn->prepare('SELECT loan_id FROM loans WHERE loan_id = ?');
$loanCheck->bind_param('i', $loanId);
$loanCheck->execute();
$loanCheck->store_result();

if ($loanCheck->num_rows === 0) {
    send_json(false, 'Selected loan does not exist.', null, 404);
}

$paymentDateDb = $paymentDate->format('Y-m-d');

$stmt = $conn->prepare('INSERT INTO payments (loan_id, amount, payment_date) VALUES (?, ?, ?)');
$stmt->bind_param('ids', $loanId, $amount, $paymentDateDb);

if ($stmt->execute()) {
    send_json(true, 'Payment recorded successfully.', [
        'payment_id' => $stmt->insert_id,
        'loan_id' => $loanId,
        'amount' => number_format($amount, 2, '.', ''),
        'payment_date' => $paymentDateDb
    ]);
}

send_json(false, 'Failed to add payment: ' . $conn->error, null, 500);
