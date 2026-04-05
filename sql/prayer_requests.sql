CREATE TABLE prayer_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prayer_text TEXT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);