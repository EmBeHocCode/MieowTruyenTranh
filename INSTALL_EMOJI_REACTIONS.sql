-- Chạy SQL này để tạo bảng review_reactions trong database
-- Chọn database trong phpMyAdmin trước khi chạy SQL này

-- Tạo bảng lưu reactions cho reviews
CREATE TABLE IF NOT EXISTS `review_reactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `review_id` int(11) NOT NULL COMMENT 'ID của review',
  `user_id` int(11) DEFAULT NULL COMMENT 'ID user nếu đã đăng nhập',
  `session_id` varchar(255) DEFAULT NULL COMMENT 'Session ID nếu chưa đăng nhập',
  `emoji_name` varchar(100) NOT NULL COMMENT 'Tên emoji (thumbsup, heart, ...)',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `review_id` (`review_id`),
  KEY `user_id` (`user_id`),
  KEY `emoji_name` (`emoji_name`),
  UNIQUE KEY `unique_reaction` (`review_id`, `user_id`, `session_id`, `emoji_name`),
  CONSTRAINT `fk_review_reactions_review` FOREIGN KEY (`review_id`) REFERENCES `book_reviews` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_review_reactions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng lưu reactions emoji cho reviews';

-- Index để tăng tốc truy vấn
CREATE INDEX idx_review_emoji ON review_reactions(review_id, emoji_name);
CREATE INDEX idx_user_session ON review_reactions(user_id, session_id);
