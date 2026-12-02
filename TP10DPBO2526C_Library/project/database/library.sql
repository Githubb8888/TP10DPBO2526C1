CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

DROP TABLE IF EXISTS loans, books, members, authors, categories;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE authors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  country VARCHAR(60) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  author_id INT NOT NULL,
  category_id INT NOT NULL,
  published_year INT NOT NULL,
  FOREIGN KEY (author_id)   REFERENCES authors(id)    ON DELETE RESTRICT,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE loans (
  id INT AUTO_INCREMENT PRIMARY KEY,
  book_id INT NOT NULL,
  member_id INT NOT NULL,
  loan_date DATE NOT NULL,
  days INT NOT NULL,
  FOREIGN KEY (book_id)   REFERENCES books(id)   ON DELETE RESTRICT,
  FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES ('Fiction'), ('Science'), ('History');
INSERT INTO authors (name, country) VALUES ('George Orwell','United Kingdom'), ('Carl Sagan','United States'), ('Pramoedya Ananta Toer','Indonesia');
INSERT INTO members (name, email) VALUES ('Alya Putri','alya@example.com'), ('Budi Santoso','budi@example.com');
INSERT INTO books (title, author_id, category_id, published_year) VALUES
  ('1984', 1, 1, 1949), ('Cosmos', 2, 2, 1980), ('This Earth of Mankind', 3, 1, 1980);
INSERT INTO loans (book_id, member_id, loan_date, days) VALUES (1, 1, CURDATE(), 7), (2, 2, CURDATE(), 14);
