-- =============================================================================
-- File: database/demo_accounts.sql
-- Project: Clothing Brand Management System
-- Purpose: Insert demo Active user accounts for all four roles.
--
-- Demo Login Credentials:
--   Admin    : admin@brand.com    / Admin1234
--   Manager  : manager@brand.com  / Manager1234
--   Customer : customer@brand.com / Customer1234
--   Staff    : staff@brand.com    / Staff1234
--
-- Import database/clothing_brand.sql FIRST before running this file.
-- =============================================================================

USE clothing_brand_db;

INSERT IGNORE INTO users (full_name, email, phone, password, role, account_status, address) VALUES
('Sadia Farzana Anisha', 'admin@brand.com', '01700000001', '$2y$10$fAcKwxQ9SuhzLyPpaSQZpu5z79Wi/OVQB9s7UaTc7kiQ1Hdhz5LaG', 'Admin', 'Active', 'Dhaka, Bangladesh'),
('Asmaul Husna', 'manager@brand.com', '01700000002', '$2y$10$xs74GYFDMmmD3ojFsx8NaOuv56ZT5E699hXPMbs27JCAUAe1Hym4e', 'Manager', 'Active', 'Dhaka, Bangladesh'),
('Jabonnasa Mim', 'customer@brand.com', '01700000003', '$2y$10$LJSfQIvsG8NiJwoqHcqCKe/r1hZmg6ylhU8wdkfn.wfeWsGexYzri', 'Customer', 'Active', 'Dhaka, Bangladesh'),
('A. K. M Habibul Islam', 'staff@brand.com', '01700000004', '$2y$10$lZp45vgCGCbyk1WZbnLdie7D.dgdGjb5WDou8YzpNKjwBM3dwXQX6', 'Staff', 'Active', 'Dhaka, Bangladesh');
