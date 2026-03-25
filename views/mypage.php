<section class="grid two">
    <div class="card">
        <h2>내 대출도서 목록</h2>
        <div class="library-table-wrap">
            <table class="library-table">
                <thead>
                    <tr>
                        <th>도서사진</th>
                        <th>도서명</th>
                        <th>저자명</th>
                        <th>대출일자</th>
                        <th>반납일</th>
                        <th>남은기간</th>
                        <th>반납</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rentals as $rental) { ?>
                    <?php $imagePath = !empty($rental['image_path']) ? $rental['image_path'] : 'assets/images/books/books1.jpg'; ?>
                    <tr class="<?php echo (int)$rental['remaining_days'] < 0 ? 'is-overdue-row' : ''; ?>">
                        <td><img src="<?php echo e($imagePath); ?>" alt="<?php echo e($rental['title']); ?>" class="table-book-image"></td>
                        <td><?php echo e($rental['title']); ?></td>
                        <td><?php echo e($rental['author']); ?></td>
                        <td><?php echo e(date('Y-m-d', strtotime($rental['rental_date']))); ?></td>
                        <td><?php echo e(date('Y-m-d', strtotime($rental['due_date']))); ?></td>
                        <td><?php echo e((int)$rental['remaining_days']); ?></td>
                        <td>
                            <form method="post" action="<?php echo e(page_url('books', 'return')); ?>">
                                <input type="hidden" name="rental_no" value="<?php echo e($rental['rental_no']); ?>">
                                <button type="submit">반납</button>
                            </form>
                        </td>
                    </tr>
                    <?php } ?>
                    <?php if (empty($rentals)) { ?>
                    <tr><td colspan="7" class="empty-state">대출 중인 도서가 없습니다.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>열람실 예약 목록</h2>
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
                            <form method="post" action="<?php echo e(page_url('seats', 'cancel')); ?>">
                                <input type="hidden" name="reservation_no" value="<?php echo e($reservation['reservation_no']); ?>">
                                <button type="submit">취소</button>
                            </form>
                        </td>
                    </tr>
                    <?php } ?>
                    <?php if (empty($reservations)) { ?>
                    <tr><td colspan="6" class="empty-state">예약된 좌석이 없습니다.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
