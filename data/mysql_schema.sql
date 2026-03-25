CREATE DATABASE IF NOT EXISTS `library_cmodule` CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `library_cmodule`;

CREATE TABLE IF NOT EXISTS users (
    user_no INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL DEFAULT '',
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS books (
    book_no INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    publisher VARCHAR(100) NOT NULL DEFAULT '',
    category VARCHAR(100) NOT NULL DEFAULT '도서',
    publish_year INT NOT NULL,
    price INT NOT NULL DEFAULT 0,
    image_path VARCHAR(255) NOT NULL DEFAULT '',
    quantity INT NOT NULL DEFAULT 1,
    available_quantity INT NOT NULL DEFAULT 1,
    description TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS book_rentals (
    rental_no INT AUTO_INCREMENT PRIMARY KEY,
    user_no INT NOT NULL,
    book_no INT NOT NULL,
    rental_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    due_date DATETIME NOT NULL,
    return_date DATETIME DEFAULT NULL,
    status ENUM('rented', 'returned') NOT NULL DEFAULT 'rented',
    CONSTRAINT fk_book_rentals_user FOREIGN KEY (user_no) REFERENCES users(user_no),
    CONSTRAINT fk_book_rentals_book FOREIGN KEY (book_no) REFERENCES books(book_no)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS seats (
    seat_no INT AUTO_INCREMENT PRIMARY KEY,
    seat_code VARCHAR(20) NOT NULL UNIQUE,
    status ENUM('available', 'reserved') NOT NULL DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS seat_reservations (
    reservation_no INT AUTO_INCREMENT PRIMARY KEY,
    user_no INT NOT NULL,
    seat_no INT NOT NULL,
    reserve_date DATE NOT NULL,
    reservation_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('reserved', 'cancelled') NOT NULL DEFAULT 'reserved',
    CONSTRAINT fk_seat_reservations_user FOREIGN KEY (user_no) REFERENCES users(user_no),
    CONSTRAINT fk_seat_reservations_seat FOREIGN KEY (seat_no) REFERENCES seats(seat_no)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS popups (
    popup_no INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    image_path VARCHAR(255) NOT NULL DEFAULT '',
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS library_status (
    status_no INT AUTO_INCREMENT PRIMARY KEY,
    region VARCHAR(50) NOT NULL,
    members_count INT NOT NULL,
    book_count INT NOT NULL,
    library_count INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
