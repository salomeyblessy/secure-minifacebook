CREATE DATABASE IF NOT EXISTS secad_minifacebook;

CREATE USER IF NOT EXISTS 'secad_team6_user'@'localhost'
IDENTIFIED BY 'CHANGE_TEAM_DB_PASSWORD';

ALTER USER 'secad_team6_user'@'localhost'
IDENTIFIED BY 'CHANGE_TEAM_DB_PASSWORD';

GRANT ALL ON secad_minifacebook.*
TO 'secad_team6_user'@'localhost';

USE secad_minifacebook;

CREATE TABLE IF NOT EXISTS users (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(100) NOT NULL
);

INSERT INTO users (username, password)
VALUES ('CHANGE_MEMBER_USERNAME', MD5('CHANGE_MEMBER_PASSWORD'))
ON DUPLICATE KEY UPDATE password = VALUES(password);