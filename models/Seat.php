<?php
class Seat {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function all() {
        return $this->pdo->query('SELECT * FROM seats ORDER BY seat_no ASC')->fetchAll();
    }
}
