ALTER TABLE users
MODIFY COLUMN role ENUM('admin', 'staff', 'customer') DEFAULT 'customer';
