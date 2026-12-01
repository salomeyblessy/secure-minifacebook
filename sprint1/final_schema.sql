
-- Team 6 - Secure miniFacebook
-- Final Shared Database Schema
-- Contributor: Asritha Sai Namineni
-- No database passwords or application credentials

CREATE DATABASE IF NOT EXISTS secad_minifacebook
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE secad_minifacebook;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    display_name VARCHAR(100) NULL,
        email VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_superuser TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- Support secure password hashes in existing databases
ALTER TABLE users
MODIFY COLUMN password VARCHAR(255) NOT NULL;

-- Posts table
CREATE TABLE IF NOT EXISTS posts (
    post_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_posts_user
        FOREIGN KEY (username)
        REFERENCES users(username)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- Comments table
CREATE TABLE IF NOT EXISTS comments (
    comment_id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    username VARCHAR(50) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_comments_post
        FOREIGN KEY (post_id)
        REFERENCES posts(post_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_comments_user
        FOREIGN KEY (username)
        REFERENCES users(username)
        ON DELETE CASCADE
) ENGINE=InnoDB;
