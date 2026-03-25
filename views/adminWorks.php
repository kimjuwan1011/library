<section class="grid two">
    <div class="card">
        <h2>도서대출현황</h2>
        <div class="library-table-wrap">
            <table class="library-table">
                <thead>
                    <tr>
                        <th>도서명</th>
                        <th>저자명</th>
                        <th>출판사</th>
                        <th>대출일자</th>
                        <th>반납일</th>
                        <th>남은기간</th>
                        <th>대출자 아이디</th>
                        <th>처리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rentals as $rental) { ?>
                    <tr class="<?php echo (int)$rental['remaining_days'] < 0 ? 'is-overdue-row' : ''; ?>">
                        <td><?php echo e($rental['title']); ?></td>
                        <td><?php echo e($rental['author']); ?></td>
                        <td><?php echo e($rental['publisher']); ?></td>
                        <td><?php echo e(date('Y-m-d', strtotime($rental['rental_date']))); ?></td>
                        <td><?php echo e(date('Y-m-d', strtotime($rental['due_date']))); ?></td>
                        <td><?php echo e((int)$rental['remaining_days']); ?></td>
                        <td><?php echo e($rental['user_id']); ?></td>
                        <td>
                            <?php if ((int)$rental['remaining_days'] < 0) { ?>
                            <form method="post" action="<?php echo e(page_url('admin_works', 'return-rental', array(), true)); ?>">
                                <input type="hidden" name="rental_no" value="<?php echo e($rental['rental_no']); ?>">
                                <button type="submit">관리자 반납</button>
                            </form>
                            <?php } else { ?>
                            -
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                    <?php if (empty($rentals)) { ?>
                    <tr><td colspan="8" class="empty-state">대출 중인 도서가 없습니다.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>열람실예약현황</h2>
        <div class="library-table-wrap">
            <table class="library-table">
                <thead>
                    <tr>
                        <th>좌석번호</th>
                        <th>예약일</th>
                        <th>시작시간</th>
                        <th>종료시간</th>
                        <th>예약자 아이디</th>
                        <th>처리</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $reservation) { ?>
                    <tr>
                        <td><?php echo e($reservation['seat_code']); ?></td>
                        <td><?php echo e($reservation['reservation_date']); ?></td>
                        <td><?php echo e(substr($reservation['start_time'], 0, 5)); ?></td>
                        <td><?php echo e(substr($reservation['end_time'], 0, 5)); ?></td>
                        <td><?php echo e($reservation['user_id']); ?></td>
                        <td>
                            <form method="post" action="<?php echo e(page_url('admin_works', 'cancel-reservation', array(), true)); ?>">
                                <input type="hidden" name="reservation_no" value="<?php echo e($reservation['reservation_no']); ?>">
                                <button type="submit">예약 취소</button>
                            </form>
                        </td>
                    </tr>
                    <?php } ?>
                    <?php if (empty($reservations)) { ?>
                    <tr><td colspan="6" class="empty-state">예약 중인 좌석이 없습니다.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
