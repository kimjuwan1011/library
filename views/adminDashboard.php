<section class="grid four stats">
    <div class="card"><strong><?php echo count($books); ?></strong><span>도서 수</span></div>
    <div class="card"><strong><?php echo count($rentals); ?></strong><span>대출 이력</span></div>
    <div class="card"><strong><?php echo count($reservations); ?></strong><span>좌석 예약</span></div>
    <div class="card"><strong><?php echo count($popups); ?></strong><span>팝업 수</span></div>
</section>
<section class="card">
    <h2>관리자 바로가기</h2>
    <div class="row gap">
        <a class="btn-link" href="<?php echo e(page_url('admin_books', '', array(), true)); ?>">신규도서등록</a>
        <a class="btn-link" href="<?php echo e(page_url('admin_works', '', array(), true)); ?>">업무조회</a>
        <a class="btn-link" href="<?php echo e(page_url('admin_popups', '', array(), true)); ?>">팝업관리</a>
    </div>
</section>
