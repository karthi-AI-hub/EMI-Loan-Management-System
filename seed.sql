CREATE DATABASE IF NOT EXISTS emi_system_db;
USE emi_system_db;

-- -----------------------------------------------------
-- CREATE TABLES (works even if all tables were dropped)
-- -----------------------------------------------------
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS customers;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE customers (
	customer_id INT AUTO_INCREMENT PRIMARY KEY,
	customer_name VARCHAR(150) NOT NULL,
	phone_number VARCHAR(30) NOT NULL,
	address TEXT,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE loans (
	loan_id INT AUTO_INCREMENT PRIMARY KEY,
	customer_id INT NOT NULL,
	loan_amount DECIMAL(12,2) NOT NULL,
	total_weeks INT NOT NULL,
	weekly_payment DECIMAL(12,2) NOT NULL,
	start_date DATE NOT NULL,
	end_date DATE NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	CONSTRAINT fk_loans_customer FOREIGN KEY (customer_id)
		REFERENCES customers(customer_id) ON DELETE CASCADE,
	INDEX idx_loans_customer_id (customer_id),
	INDEX idx_loans_end_date (end_date)
);

CREATE TABLE payments (
	payment_id INT AUTO_INCREMENT PRIMARY KEY,
	loan_id INT NOT NULL,
	amount DECIMAL(12,2) NOT NULL,
	payment_date DATE NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	CONSTRAINT fk_payments_loan FOREIGN KEY (loan_id)
		REFERENCES loans(loan_id) ON DELETE CASCADE,
	INDEX idx_payments_loan_id (loan_id),
	INDEX idx_payments_date (payment_date)
);

-- -----------------------------------------------------
-- CUSTOMERS
-- -----------------------------------------------------
INSERT INTO customers (customer_id, customer_name, phone_number, address) VALUES
(1, 'Arun Kumar', '9876501001', '12 Market Street, Coimbatore'),
(2, 'Meena R', '9876501002', '45 Gandhi Nagar, Erode'),
(3, 'Suresh Babu', '9876501003', '8 Lake View, Salem'),
(4, 'Divya N', '9876501004', '21 Anna Colony, Trichy'),
(5, 'Karthik P', '9876501005', '9 Old Bus Stand Road, Madurai'),
(6, 'Priya S', '9876501006', '14 Temple Lane, Tiruppur'),
(7, 'Vignesh M', '9876501007', '33 Green Park, Namakkal'),
(8, 'Lavanya T', '9876501008', '5 River Side, Karur');

-- -----------------------------------------------------
-- LOANS
-- weekly_payment = loan_amount / total_weeks
-- end_date = start_date + (total_weeks - 1) weeks
-- -----------------------------------------------------
INSERT INTO loans (loan_id, customer_id, loan_amount, total_weeks, weekly_payment, start_date, end_date) VALUES
(1, 1, 12000.00, 12, 1000.00, '2026-01-06', '2026-03-24'),
(2, 1, 8000.00, 16, 500.00, '2026-02-03', '2026-05-19'),
(3, 2, 15000.00, 20, 750.00, '2025-12-15', '2026-04-27'),
(4, 3, 6000.00, 10, 600.00, '2026-01-20', '2026-03-24'),
(5, 4, 10000.00, 25, 400.00, '2026-02-10', '2026-07-28'),
(6, 5, 5000.00, 8, 625.00, '2026-01-05', '2026-02-23'),
(7, 6, 18000.00, 30, 600.00, '2026-01-12', '2026-08-03'),
(8, 7, 9000.00, 15, 600.00, '2026-02-17', '2026-05-26'),
(9, 8, 7000.00, 14, 500.00, '2026-01-28', '2026-04-29'),
(10, 3, 11000.00, 22, 500.00, '2026-02-01', '2026-06-28');

-- -----------------------------------------------------
-- PAYMENTS
-- Mix of completed + ongoing loans
-- -----------------------------------------------------
INSERT INTO payments (loan_id, amount, payment_date) VALUES
-- Loan 1 (Completed: 12000)
(1, 4000.00, '2026-01-20'),
(1, 4000.00, '2026-02-17'),
(1, 4000.00, '2026-03-17'),

-- Loan 2 (Ongoing: 2000 / 8000)
(2, 500.00, '2026-02-10'),
(2, 500.00, '2026-02-17'),
(2, 1000.00, '2026-03-03'),

-- Loan 3 (Completed: 15000)
(3, 5000.00, '2026-01-05'),
(3, 5000.00, '2026-02-02'),
(3, 5000.00, '2026-03-02'),

-- Loan 4 (Ongoing: 4800 / 6000)
(4, 1200.00, '2026-01-27'),
(4, 1200.00, '2026-02-10'),
(4, 2400.00, '2026-03-10'),

-- Loan 5 (Ongoing: 1600 / 10000)
(5, 400.00, '2026-02-17'),
(5, 400.00, '2026-03-03'),
(5, 800.00, '2026-03-24'),

-- Loan 6 (Completed: 5000)
(6, 2500.00, '2026-01-19'),
(6, 2500.00, '2026-02-16'),

-- Loan 7 (Ongoing: 5400 / 18000)
(7, 1800.00, '2026-02-02'),
(7, 1800.00, '2026-03-02'),
(7, 1800.00, '2026-03-30'),

-- Loan 8 (Ongoing: 3000 / 9000)
(8, 600.00, '2026-02-24'),
(8, 1200.00, '2026-03-10'),
(8, 1200.00, '2026-03-24'),

-- Loan 9 (Completed: 7000)
(9, 2000.00, '2026-02-11'),
(9, 2500.00, '2026-03-11'),
(9, 2500.00, '2026-04-08'),

-- Loan 10 (Ongoing: 2500 / 11000)
(10, 500.00, '2026-02-08'),
(10, 1000.00, '2026-03-01'),
(10, 1000.00, '2026-03-22');
