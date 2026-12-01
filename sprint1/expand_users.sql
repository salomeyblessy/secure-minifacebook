
-- Team 6 - Sprint 1
-- Database enhancement for miniFacebook
-- Contributor: Asritha Sai Namineni

USE secad_minifacebook;

ALTER TABLE users
    ADD COLUMN display_name VARCHAR(100) NULL,
    ADD COLUMN email VARCHAR(255) NULL,
    ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
