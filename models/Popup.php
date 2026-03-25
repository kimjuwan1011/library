<?php
class Popup {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function activeList() {
        $sql = "SELECT * FROM popups WHERE is_active = 1 AND CURDATE() BETWEEN start_date AND end_date ORDER BY popup_no DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function all() {
        return $this->pdo->query('SELECT * FROM popups ORDER BY popup_no DESC')->fetchAll();
    }

    public function find($popupNo) {
        $stmt = $this->pdo->prepare('SELECT * FROM popups WHERE popup_no = ?');
        $stmt->execute(array($popupNo));
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare('INSERT INTO popups (title, content, image_path, start_date, end_date, is_active) VALUES (?, ?, ?, ?, ?, ?)');
        return $stmt->execute(array(
            trim($data['title']),
            trim($data['content']),
            isset($data['image_path']) ? trim($data['image_path']) : '',
            $data['start_date'],
            $data['end_date'],
            isset($data['is_active']) ? (int)$data['is_active'] : 1
        ));
    }

    public function update($popupNo, $data) {
        $stmt = $this->pdo->prepare('UPDATE popups SET title = ?, content = ?, image_path = ?, start_date = ?, end_date = ?, is_active = ? WHERE popup_no = ?');
        return $stmt->execute(array(
            trim($data['title']),
            trim($data['content']),
            isset($data['image_path']) ? trim($data['image_path']) : '',
            $data['start_date'],
            $data['end_date'],
            isset($data['is_active']) ? (int)$data['is_active'] : 1,
            $popupNo
        ));
    }

    public function delete($popupNo) {
        $stmt = $this->pdo->prepare('DELETE FROM popups WHERE popup_no = ?');
        return $stmt->execute(array($popupNo));
    }
}
