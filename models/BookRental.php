<?php
class BookRental {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($userNo, $bookNo) {
        $dueDate = date('Y-m-d 23:59:59', strtotime('+9 days'));
        $sql = 'INSERT INTO book_rentals (user_no, book_no, due_date, status) VALUES (?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(array($userNo, $bookNo, $dueDate, 'rented'));
    }

    public function activeByUser($userNo) {
        $sql = "SELECT br.*, b.title, b.author, b.publisher, b.image_path,
                DATEDIFF(DATE(br.due_date), CURDATE()) AS remaining_days
                FROM book_rentals br
                INNER JOIN books b ON br.book_no = b.book_no
                WHERE br.user_no = ? AND br.status = 'rented'
                ORDER BY br.rental_no DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array($userNo));
        return $stmt->fetchAll();
    }

    public function allForAdmin() {
        $sql = "SELECT br.*, u.name, u.user_id, b.title, b.author, b.publisher, b.image_path,
                DATEDIFF(DATE(br.due_date), CURDATE()) AS remaining_days
                FROM book_rentals br
                INNER JOIN users u ON br.user_no = u.user_no
                INNER JOIN books b ON br.book_no = b.book_no
                WHERE br.status = 'rented'
                ORDER BY br.rental_no DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function find($rentalNo) {
        $stmt = $this->pdo->prepare('SELECT * FROM book_rentals WHERE rental_no = ?');
        $stmt->execute(array($rentalNo));
        return $stmt->fetch();
    }

    public function markReturnedByUser($rentalNo, $userNo) {
        $stmt = $this->pdo->prepare("UPDATE book_rentals SET status = 'returned', return_date = NOW() WHERE rental_no = ? AND user_no = ? AND status = 'rented'");
        $stmt->execute(array($rentalNo, $userNo));
        return $stmt->rowCount() > 0;
    }

    public function markReturnedByAdmin($rentalNo) {
        $stmt = $this->pdo->prepare("UPDATE book_rentals SET status = 'returned', return_date = NOW() WHERE rental_no = ? AND status = 'rented'");
        $stmt->execute(array($rentalNo));
        return $stmt->rowCount() > 0;
    }
}
