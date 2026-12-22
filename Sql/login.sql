CREATE DATABASE IF NOT EXISTS lumen CHARACTER SET utf8mb4;
USE lumen;

CREATE TABLE IF NOT EXISTS users (
    user_id VARCHAR(64) PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(254) NOT NULL,
    -- Only the importer can assign a second slot for a shared legacy email.
    legacy_slot INT NOT NULL DEFAULT 0,
    UNIQUE (email, legacy_slot),
    password VARCHAR(255) NOT NULL,
    role VARCHAR(30) NOT NULL,
    signup_file VARCHAR(20) NOT NULL DEFAULT 'userSignup'
) CHARACTER SET utf8mb4;
