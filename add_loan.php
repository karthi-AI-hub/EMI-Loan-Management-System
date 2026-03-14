<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(false, 'Method not allowed', null, 405);
}

$customerId = (int)($_POST['customer_id'] ?? 0);
$loanAmount = (float)($_POST['loan_amount'] ?? 0);
$totalWeeks = (int)($_POST['total_weeks'] ?? 0);
$startDateRaw = trim($_POST['start_date'] ?? '');

if ($customerId <= 0 || $loanAmount <= 0 || $totalWeeks <= 0 || $startDateRaw === '') {
    send_json(false, 'Customer, loan amount, total weeks, and start date are required.', null, 400);
}

$startDate = DateTime::createFromFormat('Y-m-d', $startDateRaw);
if (!$startDate || $startDate->format('Y-m-d') !== $startDateRaw) {
    send_json(false, 'Start date must be in YYYY-MM-DD format.', null, 400);
}

$customerCheck = $conn->prepare('SELECT customer_id FROM customers WHERE customer_id = ?');
$customerCheck->bind_param('i', $customerId);
$customerCheck->execute();
$customerCheck->store_result();

if ($customerCheck->num_rows === 0) {
    send_json(false, 'Selected customer does not exist.', null, 404);
}

$weeklyPayment = round($loanAmount / $totalWeeks, 2);
$endDate = clone $startDate;
$endDate->modify('+' . ($totalWeeks - 1) . ' week');

$startDateDb = $startDate->format('Y-m-d');
$endDateDb = $endDate->format('Y-m-d');

$stmt = $conn->prepare(
    'INSERT INTO loans (customer_id, loan_amount, total_weeks, weekly_payment, start_date, end_date) VALUES (?, ?, ?, ?, ?, ?)'
);
$stmt->bind_param('ididss', $customerId, $loanAmount, $totalWeeks, $weeklyPayment, $startDateDb, $endDateDb);

if ($stmt->execute()) {
    send_json(true, 'Loan added successfully.', [
        'loan_id' => $stmt->insert_id,
        'customer_id' => $customerId,
        'loan_amount' => number_format($loanAmount, 2, '.', ''),
        'total_weeks' => $totalWeeks,
        'weekly_payment' => number_format($weeklyPayment, 2, '.', ''),
        'start_date' => $startDateDb,
        'end_date' => $endDateDb
    ]);
}

send_json(false, 'Failed to add loan: ' . $conn->error, null, 500);
