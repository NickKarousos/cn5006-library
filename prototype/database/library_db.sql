CREATE DATABASE IF NOT EXISTS library_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE library_db;



CREATE TABLE IF NOT EXISTS roles (
  role_id INT AUTO_INCREMENT PRIMARY KEY,
  role_name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

INSERT IGNORE INTO roles (role_id, role_name) VALUES
  (1, 'member'),
  (2, 'librarian');



  CREATE TABLE IF NOT EXISTS users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role_id INT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_role
    FOREIGN KEY (role_id) REFERENCES roles(role_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT IGNORE INTO users (user_id, username, email, password_hash, role_id) VALUES
  (1, 'member_nick', 'member@library.local', '$2y$12$FWgbIjART3WvLQArP/qqC.6uZHiNX5Q.peqi/XMTrUMJLpR9r5XJy', 1),
  (2, 'librarian_nick', 'librarian@library.local', '$2y$12$gX4ahgHB6PC9XfM6NNStzO1lp/UkHWaw21.r2iUCzpZP4Hb.rGenm', 2);


CREATE TABLE IF NOT EXISTS books (
  book_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  author VARCHAR(100) NOT NULL,
  isbn VARCHAR(20) NOT NULL,
  category VARCHAR(80) NOT NULL,
  publication_year SMALLINT UNSIGNED NULL,
  copy_code VARCHAR(30) NOT NULL UNIQUE,
  status ENUM('available', 'reserved', 'loaned') NOT NULL DEFAULT 'available',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS reservations (
  reservation_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  book_id INT NOT NULL,
  reserved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status ENUM('active', 'cancelled', 'fulfilled') NOT NULL DEFAULT 'active',
  CONSTRAINT fk_res_user
    FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT fk_res_book
    FOREIGN KEY (book_id) REFERENCES books(book_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS loans (
  loan_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  book_id INT NOT NULL,
  reservation_id INT NULL UNIQUE,
  loan_date DATE NOT NULL,
  due_date DATE NOT NULL,
  return_date DATE NULL DEFAULT NULL,
  status ENUM('active', 'returned') NOT NULL DEFAULT 'active',
  CONSTRAINT fk_loan_user
    FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT fk_loan_book
    FOREIGN KEY (book_id) REFERENCES books(book_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,
  CONSTRAINT fk_loan_reservation
    FOREIGN KEY (reservation_id) REFERENCES reservations(reservation_id)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB;