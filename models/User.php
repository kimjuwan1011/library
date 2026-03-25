<?php
class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($data) {
        $sql = 'INSERT INTO users (user_id, password, name, phone, role) VALUES (?, ?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(array(
            trim($data['user_id']),
            password_hash($data['password'], PASSWORD_DEFAULT),
            trim($data['name']),
            isset($data['phone']) ? trim($data['phone']) : '',
            'user'
        ));
    }

    public function findByUserId($userId) {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE user_id = ?');
        $stmt->execute(array($userId));
        return $stmt->fetch();
    }

    public function findByNo($userNo) {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE user_no = ?');
        $stmt->execute(array($userNo));
        return $stmt->fetch();
    }
}
