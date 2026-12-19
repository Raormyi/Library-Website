-- Creates the LibraryDatabase used by the website.
-- Import it in phpMyAdmin, or run:  mysql -u root -p < database/schema.sql

CREATE DATABASE IF NOT EXISTS LibraryDatabase DEFAULT CHARACTER SET utf8mb4;
USE LibraryDatabase;

CREATE TABLE IF NOT EXISTS users (
    user_id           INT NOT NULL AUTO_INCREMENT,
    user_name         VARCHAR(50) DEFAULT NULL,
    user_email        VARCHAR(100) NOT NULL,
    user_pwd          VARCHAR(255) DEFAULT NULL,          -- password hash, empty until the user signs up
    registration_date TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    is_admin          TINYINT(1) DEFAULT NULL,
    is_registered     TINYINT(1) DEFAULT 1,               -- 0 for borrowers added by a librarian
    PRIMARY KEY (user_id),
    UNIQUE KEY email (user_email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS books (
    isbn             VARCHAR(14) NOT NULL,
    title            VARCHAR(255) DEFAULT NULL,
    author           VARCHAR(255) DEFAULT NULL,
    genre            VARCHAR(64) DEFAULT NULL,
    year             VARCHAR(9) DEFAULT NULL,
    summary          VARCHAR(4000) DEFAULT NULL,
    classmark        VARCHAR(31) DEFAULT NULL,
    publisher        VARCHAR(127) DEFAULT NULL,
    location         VARCHAR(31) DEFAULT NULL,
    available_copies INT DEFAULT NULL,
    updated          TINYINT(1) DEFAULT 0,                -- set once update-books.py has filled in the details
    PRIMARY KEY (isbn)
) ENGINE=InnoDB;

-- Each barcode sticker belongs to one book
CREATE TABLE IF NOT EXISTS barcodes (
    barcode VARCHAR(8) NOT NULL,
    isbn    VARCHAR(14) NOT NULL,
    PRIMARY KEY (barcode),
    KEY isbn (isbn),
    CONSTRAINT barcodes_ibfk_1 FOREIGN KEY (isbn) REFERENCES books (isbn) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS book_uploads (
    barcode     VARCHAR(8) DEFAULT NULL,
    upload_time TIMESTAMP NULL DEFAULT NULL,
    KEY barcode (barcode),
    CONSTRAINT book_uploads_ibfk_1 FOREIGN KEY (barcode) REFERENCES barcodes (barcode)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS borrow_records (
    id             INT NOT NULL AUTO_INCREMENT,
    barcode        VARCHAR(8) DEFAULT NULL,
    borrower_email VARCHAR(100) DEFAULT NULL,
    borrow_date    TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    return_date    TIMESTAMP NULL DEFAULT NULL,           -- empty while the book is on loan
    PRIMARY KEY (id),
    KEY barcode (barcode),
    KEY fk_users (borrower_email),
    CONSTRAINT borrow_records_ibfk_3 FOREIGN KEY (barcode) REFERENCES barcodes (barcode),
    CONSTRAINT fk_users FOREIGN KEY (borrower_email) REFERENCES users (user_email) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ratings (
    rating_id   INT NOT NULL AUTO_INCREMENT,
    user_id     INT NOT NULL,
    isbn        VARCHAR(14) NOT NULL,
    rating      SMALLINT DEFAULT NULL,
    rating_date TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (rating_id),
    KEY user_id (user_id),
    KEY isbn (isbn),
    CONSTRAINT ratings_ibfk_1 FOREIGN KEY (user_id) REFERENCES users (user_id) ON DELETE CASCADE,
    CONSTRAINT ratings_ibfk_2 FOREIGN KEY (isbn) REFERENCES books (isbn) ON DELETE CASCADE
) ENGINE=InnoDB;
