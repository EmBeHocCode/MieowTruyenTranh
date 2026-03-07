CREATE TABLE IF NOT EXISTS book_reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL,
    title VARCHAR(150) DEFAULT NULL,
    comment TEXT NOT NULL,
    helpful_count INT NOT NULL DEFAULT 0,
    status ENUM('approved', 'hidden') NOT NULL DEFAULT 'approved',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_book_user (book_id, user_id),
    KEY idx_book (book_id),
    KEY idx_status (status)
);

CREATE TABLE IF NOT EXISTS shop_reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL,
    title VARCHAR(150) DEFAULT NULL,
    comment TEXT NOT NULL,
    helpful_count INT NOT NULL DEFAULT 0,
    status ENUM('approved', 'hidden') NOT NULL DEFAULT 'approved',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_shop_user (user_id),
    KEY idx_status (status)
);
