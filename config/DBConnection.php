<?php
class DBConnection {
    private static $instance = null;
    private $pdo = null;

    private $host = 'localhost';
    private $port = '3306';
    private $dbname = 'library_cmodule';
    private $username = 'root';
    private $password = '';

    private function __construct() {
        try {
            $dsn = 'mysql:host=' . $this->host . ';port=' . $this->port . ';charset=utf8';
            $this->pdo = new PDO($dsn, $this->username, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->initializeDatabase();
            $this->pdo->exec('USE `' . $this->dbname . '`');
            $this->pdo->exec("SET NAMES utf8");
        } catch (PDOException $e) {
            die('DB 연결 실패: ' . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    private function initializeDatabase() {
        $sql = file_get_contents(dirname(__DIR__) . '/data/mysql_schema.sql');
        $parts = explode(";\n", $sql);
        foreach ($parts as $part) {
            $query = trim($part);
            if ($query !== '') {
                $this->pdo->exec($query);
            }
        }

        $this->pdo->exec('CREATE DATABASE IF NOT EXISTS `' . $this->dbname . '` CHARACTER SET utf8 COLLATE utf8_general_ci');
        $this->pdo->exec('USE `' . $this->dbname . '`');

        $this->ensureSchemaCompatibility();
        $this->seedIfNeeded();
    }

    private function ensureSchemaCompatibility() {
        $this->ensureColumn('users', 'phone', "ALTER TABLE users ADD COLUMN phone VARCHAR(20) NOT NULL DEFAULT '' AFTER name");

        $this->ensureColumn('books', 'publisher', "ALTER TABLE books ADD COLUMN publisher VARCHAR(100) NOT NULL DEFAULT '' AFTER author");
        $this->ensureColumn('books', 'category', "ALTER TABLE books ADD COLUMN category VARCHAR(100) NOT NULL DEFAULT '도서' AFTER publisher");
        $this->ensureColumn('books', 'price', "ALTER TABLE books ADD COLUMN price INT NOT NULL DEFAULT 0 AFTER publish_year");
        $this->ensureColumn('books', 'image_path', "ALTER TABLE books ADD COLUMN image_path VARCHAR(255) NOT NULL DEFAULT '' AFTER price");

        $this->ensureColumn('seat_reservations', 'reservation_date', "ALTER TABLE seat_reservations ADD COLUMN reservation_date DATE NOT NULL DEFAULT '2000-01-01' AFTER reserve_date");
        $this->ensureColumn('seat_reservations', 'start_time', "ALTER TABLE seat_reservations ADD COLUMN start_time TIME NOT NULL DEFAULT '09:00:00' AFTER reservation_date");
        $this->ensureColumn('seat_reservations', 'end_time', "ALTER TABLE seat_reservations ADD COLUMN end_time TIME NOT NULL DEFAULT '18:00:00' AFTER start_time");

        $this->ensureColumn('popups', 'image_path', "ALTER TABLE popups ADD COLUMN image_path VARCHAR(255) NOT NULL DEFAULT '' AFTER content");

        $this->pdo->exec("UPDATE seat_reservations SET reservation_date = reserve_date WHERE reservation_date = '2000-01-01'");
    }

    private function ensureColumn($table, $column, $sql) {
        $stmt = $this->pdo->prepare("SHOW COLUMNS FROM `" . $table . "` LIKE ?");
        $stmt->execute(array($column));
        if (!$stmt->fetch()) {
            $this->pdo->exec($sql);
        }
    }

    private function seedIfNeeded() {
        $count = $this->pdo->query('SELECT COUNT(*) AS cnt FROM users')->fetch();
        if ((int)$count['cnt'] === 0) {
            $password = password_hash('1234', PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare('INSERT INTO users (user_id, password, name, phone, role) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute(array('admin', $password, '관리자', '', 'admin'));
            $stmt->execute(array('student', $password, '학생회원', '', 'user'));
        }

        $bookCount = $this->pdo->query('SELECT COUNT(*) AS cnt FROM books')->fetch();
        if ((int)$bookCount['cnt'] === 0) {
            $this->seedBooks();
        }

        $seatCount = $this->pdo->query('SELECT COUNT(*) AS cnt FROM seats')->fetch();
        if ((int)$seatCount['cnt'] === 0) {
            $stmt = $this->pdo->prepare('INSERT INTO seats (seat_code, status) VALUES (?, ?)');
            for ($r = 1; $r <= 5; $r++) {
                for ($c = 1; $c <= 15; $c++) {
                    $stmt->execute(array(chr(64 + $r) . '-' . $c, 'available'));
                }
            }
        }

        $popupCount = $this->pdo->query('SELECT COUNT(*) AS cnt FROM popups')->fetch();
        if ((int)$popupCount['cnt'] === 0) {
            $stmt = $this->pdo->prepare('INSERT INTO popups (title, content, image_path, start_date, end_date, is_active) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute(array('도서관 이용 안내', '열람실 예약은 1인 최대 4석까지 가능합니다.', '', date('Y-m-d'), date('Y-m-d', strtotime('+30 days')), 1));
        }

        $statusCount = $this->pdo->query('SELECT COUNT(*) AS cnt FROM library_status')->fetch();
        if ((int)$statusCount['cnt'] === 0) {
            $rows = array(
                array('서울', 12000, 42000, 210),
                array('부산', 8400, 25000, 135),
                array('대구', 6200, 18000, 96),
                array('인천', 7100, 22000, 105),
                array('광주', 4500, 12000, 72),
                array('대전', 4000, 11000, 64),
                array('울산', 3500, 9800, 58)
            );
            $stmt = $this->pdo->prepare('INSERT INTO library_status (region, members_count, book_count, library_count) VALUES (?, ?, ?, ?)');
            foreach ($rows as $row) {
                $stmt->execute($row);
            }
        }
    }

    private function seedBooks() {
        $jsonPath = dirname(__DIR__) . '/data/books.json';
        $rows = json_decode(file_get_contents($jsonPath), true);
        if (!is_array($rows)) {
            $rows = array();
        }

        $stmt = $this->pdo->prepare('INSERT INTO books (title, author, publisher, category, publish_year, price, quantity, available_quantity, description, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $defaultImages = array(
            'assets/images/books/books1.jpg',
            'assets/images/books/books2.jpg',
            'assets/images/books/books3.jpg',
            'assets/images/books/books4.jpg',
            'assets/images/books/books5.jpg',
            'assets/images/books/books6.jpg',
            'assets/images/books/books7.jpg'
        );

        foreach ($rows as $index => $row) {
            $imagePath = $defaultImages[$index % count($defaultImages)];
            $stmt->execute(array(
                isset($row['서명']) ? $row['서명'] : '',
                isset($row['저자']) ? $row['저자'] : '',
                '미상',
                '도서',
                isset($row['발행년']) ? (int)$row['발행년'] : 0,
                isset($row['가격']) ? (int)$row['가격'] : 0,
                3,
                3,
                '',
                $imagePath
            ));
        }
    }
}
