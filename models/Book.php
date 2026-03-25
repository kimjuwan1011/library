<?php
class Book {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function syncCatalogFromFiles() {
        $catalogRows = $this->loadCatalogRows();
        if (empty($catalogRows)) {
            return 0;
        }

        $findStmt = $this->pdo->prepare('SELECT book_no, image_path FROM books WHERE title = ? AND author = ? ORDER BY book_no ASC LIMIT 1');
        $updateStmt = $this->pdo->prepare('UPDATE books SET publisher = ?, category = ?, publish_year = ?, price = ?, description = ?, image_path = ? WHERE book_no = ?');
        $insertStmt = $this->pdo->prepare('INSERT INTO books (title, author, publisher, category, publish_year, price, quantity, available_quantity, description, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $syncedCount = 0;

        $this->pdo->beginTransaction();
        try {
            foreach ($catalogRows as $row) {
                $findStmt->execute(array($row['title'], $row['author']));
                $existing = $findStmt->fetch();

                if ($existing) {
                    $imagePath = $row['image_path'] !== '' ? $row['image_path'] : $existing['image_path'];
                    $updateStmt->execute(array(
                        $row['publisher'],
                        $row['category'],
                        $row['publish_year'],
                        $row['price'],
                        $row['description'],
                        $imagePath,
                        $existing['book_no']
                    ));
                } else {
                    $insertStmt->execute(array(
                        $row['title'],
                        $row['author'],
                        $row['publisher'],
                        $row['category'],
                        $row['publish_year'],
                        $row['price'],
                        $row['quantity'],
                        $row['available_quantity'],
                        $row['description'],
                        $row['image_path']
                    ));
                }

                $syncedCount++;
            }

            $this->pdo->commit();
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }

        return $syncedCount;
    }

    public function allForListing($userNo = 0) {
        $sql = "SELECT b.*,
                (
                    SELECT MIN(br.due_date)
                    FROM book_rentals br
                    WHERE br.book_no = b.book_no AND br.status = 'rented'
                ) AS next_due_date,
                (
                    SELECT COUNT(*)
                    FROM book_rentals br
                    WHERE br.book_no = b.book_no AND br.status = 'rented'
                ) AS active_rental_count,
                (
                    SELECT COUNT(*)
                    FROM book_rentals br
                    WHERE br.book_no = b.book_no AND br.user_no = ? AND br.status = 'rented'
                ) AS user_rented_count
                FROM books b
                ORDER BY b.book_no DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array((int)$userNo));
        return $stmt->fetchAll();
    }

    public function all() {
        return $this->pdo->query('SELECT * FROM books ORDER BY book_no DESC')->fetchAll();
    }

    public function create($data) {
        $sql = 'INSERT INTO books (title, author, publisher, category, publish_year, price, quantity, available_quantity, description, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(array(
            trim($data['title']),
            trim($data['author']),
            trim($data['publisher']),
            isset($data['category']) && trim($data['category']) !== '' ? trim($data['category']) : '도서',
            (int)$data['publish_year'],
            (int)$data['price'],
            (int)$data['quantity'],
            (int)$data['quantity'],
            isset($data['description']) ? trim($data['description']) : '',
            isset($data['image_path']) ? trim($data['image_path']) : ''
        ));
    }

    public function find($bookNo) {
        $stmt = $this->pdo->prepare('SELECT * FROM books WHERE book_no = ?');
        $stmt->execute(array($bookNo));
        return $stmt->fetch();
    }

    public function decreaseAvailable($bookNo) {
        $stmt = $this->pdo->prepare('UPDATE books SET available_quantity = available_quantity - 1 WHERE book_no = ? AND available_quantity > 0');
        $stmt->execute(array($bookNo));
        return $stmt->rowCount() > 0;
    }

    public function increaseAvailable($bookNo) {
        $stmt = $this->pdo->prepare('UPDATE books SET available_quantity = available_quantity + 1 WHERE book_no = ? AND available_quantity < quantity');
        $stmt->execute(array($bookNo));
        return $stmt->rowCount() > 0;
    }

    private function loadCatalogRows() {
        $catalog = array();

        foreach ($this->catalogSourcePaths() as $path) {
            $rows = $this->decodeJsonFile($path);
            foreach ($rows as $index => $row) {
                $normalized = $this->normalizeCatalogRow($row, $index);
                if ($normalized === null) {
                    continue;
                }
                $catalog[$this->catalogKey($normalized['title'], $normalized['author'])] = $normalized;
            }
        }

        return array_values($catalog);
    }

    private function catalogSourcePaths() {
        $dataDir = dirname(__DIR__) . '/data';
        $paths = array();
        $candidates = array(
            $dataDir . '/도서정보.json',
            $dataDir . '/도서정보.json',
            $dataDir . '/books.json'
        );

        foreach ($candidates as $path) {
            if (file_exists($path) && !in_array($path, $paths, true)) {
                $paths[] = $path;
            }
        }

        foreach (glob($dataDir . '/*도서정보.json') as $path) {
            if (!in_array($path, $paths, true)) {
                $paths[] = $path;
            }
        }

        return $paths;
    }

    private function decodeJsonFile($path) {
        $contents = @file_get_contents($path);
        if (!is_string($contents) || trim($contents) === '') {
            return array();
        }

        $decoded = json_decode($contents, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'UTF-8//IGNORE', $contents);
            if ($converted !== false) {
                $decoded = json_decode($converted, true);
                if (is_array($decoded)) {
                    return $decoded;
                }
            }
        }

        return array();
    }

    private function normalizeCatalogRow($row, $index) {
        if (!is_array($row)) {
            return null;
        }

        $title = isset($row['title']) ? trim($row['title']) : '';
        if ($title === '' && isset($row['서명'])) {
            $title = trim($row['서명']);
        }

        $author = isset($row['author']) ? trim($row['author']) : '';
        if ($author === '' && isset($row['저자'])) {
            $author = trim($row['저자']);
        }

        if ($title === '' || $author === '') {
            return null;
        }

        $publisher = isset($row['publisher']) ? trim($row['publisher']) : '';
        if ($publisher === '' && isset($row['출판사'])) {
            $publisher = trim($row['출판사']);
        }
        if ($publisher === '') {
            $publisher = '미상';
        }

        $category = isset($row['category']) && trim($row['category']) !== '' ? trim($row['category']) : '도서';
        $publishYear = $this->normalizeInteger(isset($row['publish_year']) ? $row['publish_year'] : (isset($row['발행년']) ? $row['발행년'] : 0));
        $price = $this->normalizeInteger(isset($row['price']) ? $row['price'] : (isset($row['가격']) ? $row['가격'] : 0));
        $quantity = $this->normalizeInteger(isset($row['quantity']) ? $row['quantity'] : (isset($row['수량']) ? $row['수량'] : 3));
        if ($quantity < 1) {
            $quantity = 1;
        }

        $availableQuantity = $this->normalizeInteger(isset($row['available_quantity']) ? $row['available_quantity'] : $quantity);
        if ($availableQuantity < 0) {
            $availableQuantity = 0;
        }
        if ($availableQuantity > $quantity) {
            $availableQuantity = $quantity;
        }

        $description = isset($row['description']) ? trim($row['description']) : '';
        if ($description === '' && isset($row['설명'])) {
            $description = trim($row['설명']);
        }

        return array(
            'title' => $title,
            'author' => $author,
            'publisher' => $publisher,
            'category' => $category,
            'publish_year' => $publishYear,
            'price' => $price,
            'quantity' => $quantity,
            'available_quantity' => $availableQuantity,
            'description' => $description,
            'image_path' => $this->resolveCatalogImagePath($row, $index)
        );
    }

    private function resolveCatalogImagePath($row, $index) {
        $candidates = array();
        if (isset($row['image_path']) && trim($row['image_path']) !== '') {
            $candidates[] = trim($row['image_path']);
        }
        if (isset($row['이미지']) && trim($row['이미지']) !== '') {
            $candidates[] = 'assets/images/books/' . basename(trim($row['이미지']));
        }

        foreach ($candidates as $candidate) {
            $candidate = str_replace('\\', '/', $candidate);
            if ($candidate !== '' && file_exists(dirname(__DIR__) . '/' . $candidate)) {
                return $candidate;
            }
        }

        $defaultImages = array(
            'assets/images/books/books1.jpg',
            'assets/images/books/books2.jpg',
            'assets/images/books/books3.jpg',
            'assets/images/books/books4.jpg',
            'assets/images/books/books5.jpg',
            'assets/images/books/books6.jpg',
            'assets/images/books/books7.jpg'
        );

        return $defaultImages[$index % count($defaultImages)];
    }

    private function catalogKey($title, $author) {
        return md5($title . "\n" . $author);
    }

    private function normalizeInteger($value) {
        if (is_int($value)) {
            return $value;
        }

        if (is_float($value)) {
            return (int)$value;
        }

        if (is_string($value)) {
            $digits = preg_replace('/[^0-9\-]/', '', $value);
            if ($digits === '' || $digits === '-') {
                return 0;
            }
            return (int)$digits;
        }

        return 0;
    }
}
