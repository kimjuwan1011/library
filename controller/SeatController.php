<?php
require_once dirname(__DIR__) . '/models/Seat.php';
require_once dirname(__DIR__) . '/models/SeatReservation.php';

class SeatController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function index() {
        $seatModel = new Seat($this->db);
        $seatReservationModel = new SeatReservation($this->db);
        $reservationDate = isset($_GET['reservation_date']) && $_GET['reservation_date'] !== '' ? $_GET['reservation_date'] : date('Y-m-d');
        $startTime = isset($_GET['start_time']) && $_GET['start_time'] !== '' ? $_GET['start_time'] : '09:00';
        $endTime = isset($_GET['end_time']) && $_GET['end_time'] !== '' ? $_GET['end_time'] : '18:00';

        $seats = $seatModel->all();
        $reservations = $seatReservationModel->reservationsByDate($reservationDate);
        $pageTitle = '열람실 예약';
        $viewFile = dirname(__DIR__) . '/views/seatReservation.php';
        include dirname(__DIR__) . '/views/template.php';
    }

    public function reserve() {
        require_login();

        $seatNos = isset($_POST['seat_no']) ? $_POST['seat_no'] : array();
        $reservationDate = isset($_POST['reservation_date']) ? trim($_POST['reservation_date']) : '';
        $startTime = isset($_POST['start_time']) ? trim($_POST['start_time']) : '';
        $endTime = isset($_POST['end_time']) ? trim($_POST['end_time']) : '';

        if (is_array($seatNos)) {
            $seatNos = array_values(array_unique(array_map('intval', $seatNos)));
        }

        if (!is_array($seatNos) || count($seatNos) < 1) {
            flash_set('error', '예약할 좌석을 선택해주세요.');
            redirect_to(page_url('seats', '', array(
                'reservation_date' => $reservationDate,
                'start_time' => $startTime,
                'end_time' => $endTime
            )));
        }

        if (count($seatNos) > 4) {
            flash_set('error', '1회 최대 4석까지 예약할 수 있습니다.');
            redirect_to(page_url('seats', '', array(
                'reservation_date' => $reservationDate,
                'start_time' => $startTime,
                'end_time' => $endTime
            )));
        }

        if ($reservationDate === '' || $startTime === '' || $endTime === '') {
            flash_set('error', '예약일과 이용시간을 입력해주세요.');
            redirect_to_page('seats');
        }

        if ($reservationDate < date('Y-m-d')) {
            flash_set('error', '오늘 이전 날짜는 예약할 수 없습니다.');
            redirect_to(page_url('seats', '', array(
                'reservation_date' => $reservationDate,
                'start_time' => $startTime,
                'end_time' => $endTime
            )));
        }

        if (strtotime($reservationDate . ' ' . $startTime) >= strtotime($reservationDate . ' ' . $endTime)) {
            flash_set('error', '종료시간은 시작시간보다 늦어야 합니다.');
            redirect_to(page_url('seats', '', array(
                'reservation_date' => $reservationDate,
                'start_time' => $startTime,
                'end_time' => $endTime
            )));
        }
        $seatReservationModel = new SeatReservation($this->db);
        $conflicts = $seatReservationModel->findConflictingSeatCodes($seatNos, $reservationDate, $startTime, $endTime);
        if (!empty($conflicts)) {
            $seatCodes = array();
            foreach ($conflicts as $conflict) {
                $seatCodes[] = $conflict['seat_code'];
            }
            flash_set('error', '시간이 겹치는 좌석이 있습니다: ' . implode(', ', $seatCodes));
            redirect_to(page_url('seats', '', array(
                'reservation_date' => $reservationDate,
                'start_time' => $startTime,
                'end_time' => $endTime
            )));
        }

        $this->db->beginTransaction();
        try {
            foreach ($seatNos as $seatNo) {
                $seatReservationModel->create($_SESSION['user']['user_no'], $seatNo, $reservationDate, $startTime, $endTime);
            }
            $this->db->commit();
            flash_set('success', '좌석 예약이 완료되었습니다.');
        } catch (Exception $e) {
            $this->db->rollBack();
            flash_set('error', '좌석 예약 처리 중 오류가 발생했습니다.');
        }

        redirect_to(page_url('seats', '', array(
            'reservation_date' => $reservationDate,
            'start_time' => $startTime,
            'end_time' => $endTime
        )));
    }

    public function cancel() {
        require_login();
        $reservationNo = (int)$_POST['reservation_no'];
        $seatReservationModel = new SeatReservation($this->db);
        if ($seatReservationModel->cancelByUser($reservationNo, $_SESSION['user']['user_no'])) {
            flash_set('success', '좌석 예약이 취소되었습니다.');
        } else {
            flash_set('error', '취소할 수 없는 예약입니다.');
        }
        redirect_to_page('mypage');
    }
}
