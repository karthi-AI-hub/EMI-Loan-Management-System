<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_json(false, 'Method not allowed', null, 405);
}

$sql = "
    SELECT
        l.loan_id,
        l.customer_id,
        c.customer_name,
        c.phone_number,
        l.loan_amount,
        l.total_weeks,
        l.weekly_payment,
        l.start_date,
        l.end_date,
        IFNULL(SUM(p.amount), 0) AS total_paid,
        GREATEST(l.loan_amount - IFNULL(SUM(p.amount), 0), 0) AS remaining,
        CASE
            WHEN IFNULL(SUM(p.amount), 0) >= l.loan_amount THEN 'Completed'
            ELSE 'Ongoing'
        END AS status
    FROM loans l
    INNER JOIN customers c ON c.customer_id = l.customer_id
    LEFT JOIN payments p ON p.loan_id = l.loan_id
    GROUP BY l.loan_id
    ORDER BY l.loan_id ASC
";

$result = $conn->query($sql);
$loans = [];

while ($row = $result->fetch_assoc()) {
    $loans[] = $row;
}

send_json(true, 'Loans fetched successfully.', $loans);
