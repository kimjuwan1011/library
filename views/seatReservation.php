<?php
$reservationsBySeat = array();
foreach ($reservations as $reservation) {
    $seatNo = $reservation['seat_no'];
    if (!isset($reservationsBySeat[$seatNo])) {
        $reservationsBySeat[$seatNo] = array();
    }
    $reservationsBySeat[$seatNo][] = $reservation;
}
?>
<section class="card">
    <h2>열람실 예약</h2>
    <p class="muted">좌석은 클릭으로 다중 선택할 수 있으며, 드래그로 연속 선택도 지원합니다. 1회 최대 4석까지 예약할 수 있습니다.</p>

    <form method="get" class="reservation-filter">
        <input type="hidden" name="page" value="seats">
        <label>예약일<input type="date" name="reservation_date" min="<?php echo e(date('Y-m-d')); ?>" value="<?php echo e($reservationDate); ?>" required></label>
        <label>시작시간<input type="time" name="start_time" value="<?php echo e($startTime); ?>" required></label>
        <label>종료시간<input type="time" name="end_time" value="<?php echo e($endTime); ?>" required></label>
        <button type="submit">조회</button>
    </form>

    <form method="post" action="<?php echo e(page_url('seats', 'reserve')); ?>" id="seat-reservation-form">
        <input type="hidden" name="reservation_date" value="<?php echo e($reservationDate); ?>">
        <input type="hidden" name="start_time" value="<?php echo e($startTime); ?>">
        <input type="hidden" name="end_time" value="<?php echo e($endTime); ?>">

        <div class="seat-legend">
            <span><i class="legend-box available"></i> 예약 가능</span>
            <span><i class="legend-box selected"></i> 선택됨</span>
            <span><i class="legend-box reserved"></i> 예약 불가</span>
        </div>

        <div class="seat-grid seat-grid-large" id="seat-grid" data-max-select="4">
            <?php foreach ($seats as $seat) { ?>
            <?php
            $tooltipLines = array();
            $isReserved = false;
            if (isset($reservationsBySeat[$seat['seat_no']])) {
                foreach ($reservationsBySeat[$seat['seat_no']] as $reservation) {
                    $tooltipLines[] = $reservation['reservation_date'] . ' ' . substr($reservation['start_time'], 0, 5) . ' ~ ' . substr($reservation['end_time'], 0, 5) . ' / ' . $reservation['user_id'];
                    if (!($reservation['end_time'] <= $startTime || $reservation['start_time'] >= $endTime)) {
                        $isReserved = true;
                    }
                }
            }
            ?>
            <label class="seat-box <?php echo $isReserved ? 'reserved' : 'available'; ?>" data-seat-box data-tooltip="<?php echo e(implode("\n", $tooltipLines)); ?>">
                <input type="checkbox" name="seat_no[]" value="<?php echo e($seat['seat_no']); ?>" <?php echo $isReserved ? 'disabled' : ''; ?>>
                <span><?php echo e($seat['seat_code']); ?></span>
            </label>
            <?php } ?>
        </div>

        <div class="reservation-actions">
            <strong class="seat-count-summary" id="seat-count-summary">선택 좌석 수: <span id="selected-seat-count">0</span> / 4</strong>
            <button type="submit">예약하기</button>
        </div>
    </form>
</section>
