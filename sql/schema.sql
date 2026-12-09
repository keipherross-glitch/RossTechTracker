-- RossTech Expense Tracker: database schema (MySQL)
-- Import this file in phpMyAdmin (Import tab) or run: mysql -u root -p < sql/schema.sql

CREATE DATABASE IF NOT EXISTS rosstech_expenses
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rosstech_expenses;

-- Staff accounts. Passwords are stored as hashes only (password_hash()).
CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('staff','admin') NOT NULL DEFAULT 'staff',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Spending categories (Cloud, Network, Data, ...).
CREATE TABLE categories (
  id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- One row per expense. Each belongs to one user and one category (1:M each).
CREATE TABLE expenses (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id      INT UNSIGNED NOT NULL,
  category_id  INT UNSIGNED NOT NULL,
  description  VARCHAR(255) NOT NULL,
  amount       DECIMAL(10,2) NOT NULL,
  expense_date DATE NOT NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)     REFERENCES users(id)      ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Contact form submissions sent to the administrator.
CREATE TABLE messages (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  body       TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Starter categories for an IT services company.
INSERT INTO categories (name) VALUES
  ('Cloud Services'), ('Network Equipment'), ('Data & Storage'),
  ('Hardware'), ('Software Licences'), ('Client Project Costs'), ('Other');

  ALTER TABLE messages
  ADD COLUMN topic VARCHAR(30) NOT NULL DEFAULT 'General' AFTER email;