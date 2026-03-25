<?php
class SeatReservation {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($userNo, $seatNo, $reservationDate, $startTime, $endTime) {
        $sql = "INSERT INTO seat_reservations (user_no, seat_no, reserve_date, reservation_date, start_time, end_time, status)
                VALUES (?, ?, ?, ?, ?, ?, 'reserved')";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(array($userNo, $seatNo, $reservationDate, $reservationDate, $startTime, $endTime));
    }

    public function findConflictingSeatCodes($seatNos, $reservationDate, $startTime, $endTime) {
        if (empty($seatNos)) {
            return array();
        }

        $placeholders = implode(',', array_fill(0, count($seatNos), '?'));
        $sql = "SELECT s.seat_code
                FROM seat_reservations sr
                INNER JOIN seats s ON sr.seat_no = s.seat_no
                WHERE sr.seat_no IN (" . $placeholders . ")
                  AND sr.reservation_date = ?
                  AND sr.status = 'reserved'
                  AND NOT (sr.end_time <= ? OR sr.start_time >= ?)";

        $params = $seatNos;
        $params[] = $reservationDate;
        $params[] = $startTime;
        $params[] = $endTime;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function reservationsByDate($reservationDate) {
        $sql = "SELECT sr.*, u.user_id, u.name, s.seat_code
                FROM seat_reservations sr
                INNER JOIN users u ON sr.user_no = u.user_no
                INNER JOIN seats s ON sr.seat_no = s.seat_no
                WHERE sr.reservation_date = ? AND sr.status = 'reserved'
                ORDER BY sr.start_time ASC, s.seat_no ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array($reservationDate));
        return $stmt->fetchAll();
    }

    public function activeByUser($userNo) {
        $sql = "SELECT sr.*, s.seat_code, u.user_id
                FROM seat_reservations sr
                INNER JOIN seats s ON sr.seat_no = s.seat_no
                INNER JOIN users u ON sr.user_no = u.user_no
                WHERE sr.user_no = ? AND sr.status = 'reserved'
                ORDER BY sr.reservation_date DESC, sr.start_time ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array($userNo));
        return $stmt->fetchAll();
    }

    public function allForAdmin() {
        $sql = "SELECT sr.*, u.name, u.user_id, s.seat_code
                FROM seat_reservations sr
                INNER JOIN users u ON sr.user_no = u.user_no
                INNER JOIN seats s ON sr.seat_no = s.seat_no
                WHERE sr.status = 'reserved'
                ORDER BY sr.reservation_date DESC, sr.start_time ASC, s.seat_no ASC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function cancelByUser($reservationNo, $userNo) {
        $stmt = $this->pdo->prepare("UPDATE seat_reservations SET status = 'cancelled' WHERE reservation_no = ? AND user_no = ? AND status = 'reserved'");
        $stmt->execute(array($reservationNo, $userNo));
        return $stmt->rowCount() > 0;
    }

    public function cancelByAdmin($reservationNo) {
        $stmt = $this->pdo->prepare("UPDATE seat_reservations SET status = 'cancelled' WHERE reservation_no = ? AND status = 'reserved'");
        $stmt->execute(array($reservationNo));
        return $stmt->rowCount() > 0;
    }

    public function find($reservationNo) {
        $stmt = $this->pdo->prepare('SELECT * FROM seat_reservations WHERE reservation_no = ?');
        $stmt->execute(array($reservationNo));
        return $stmt->fetch();
    }
}
