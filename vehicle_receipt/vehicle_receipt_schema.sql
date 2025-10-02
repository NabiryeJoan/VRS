CREATE TABLE vehicle_receipts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    receipt_no VARCHAR(20) UNIQUE NOT NULL,
    vehicle_number VARCHAR(50) NOT NULL,
    purpose TEXT NOT NULL,
    cargo TEXT NOT NULL,
    check_in DATETIME DEFAULT CURRENT_TIMESTAMP,
    check_out DATETIME NULL,
    attendant_name VARCHAR(100),
    status ENUM('IN', 'OUT') DEFAULT 'IN'
);
