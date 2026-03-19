-- 손북(SonBook) DB 스키마
CREATE DATABASE IF NOT EXISTS sonbook DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sonbook;

-- 사용자
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  email VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  role ENUM('parent', 'child') NOT NULL DEFAULT 'parent',
  parent_id INT NULL,
  pin VARCHAR(4) NULL COMMENT '아이용 간단 비밀번호',
  avatar VARCHAR(20) DEFAULT 'bear' COMMENT '아이 아바타 아이콘',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (parent_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 책 정보 (ISBN 기준 중복 방지)
CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  isbn VARCHAR(13) UNIQUE,
  title VARCHAR(200) NOT NULL,
  author VARCHAR(200),
  publisher VARCHAR(100),
  cover_url VARCHAR(500) COMMENT '네이버 API 표지 URL',
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 독서 기록
CREATE TABLE reading_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  book_id INT NOT NULL,
  photo_path VARCHAR(500) NULL COMMENT '촬영한 사진 경로',
  read_at DATE NOT NULL COMMENT '읽은 날짜',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
  INDEX idx_user_read (user_id, read_at)
) ENGINE=InnoDB;
