<section class="hero">
    <div>
        <h1>도서관 통합 서비스</h1>
        <p>자료실 대출, 열람실 예약, 전국 도서관 현황 조회를 한 화면 흐름으로 제공합니다.</p>
    </div>
    <div class="hero-actions">
        <?php if (!is_logged_in()) { ?>
            <a href="<?php echo e(page_url('home', '', array('modal' => 'login'))); ?>" class="btn-link" data-auth-trigger="login">로그인</a>
            <a href="<?php echo e(page_url('home', '', array('modal' => 'signup'))); ?>" class="btn-link secondary-link" data-auth-trigger="signup">회원가입</a>
        <?php } else { ?>
            <a href="<?php echo e(page_url('books')); ?>" class="btn-link">자료실 바로가기</a>
        <?php } ?>
    </div>
</section>

<?php if (!empty($popups)) { ?>
<div class="popup-modal-wrap" id="popup-modal-wrap">
    <?php foreach ($popups as $index => $popup) { ?>
    <section class="popup-modal" data-popup-modal>
        <div class="popup-box popup-box-modal">
            <button type="button" class="popup-close" data-popup-close>&times;</button>
            <?php if (!empty($popup['image_path'])) { ?>
                <img src="<?php echo e($popup['image_path']); ?>" alt="<?php echo e($popup['title']); ?>" class="popup-image">
            <?php } ?>
            <h3><?php echo e($popup['title']); ?></h3>
            <p><?php echo nl2br(e($popup['content'])); ?></p>
            <small><?php echo e($popup['start_date']); ?> ~ <?php echo e($popup['end_date']); ?></small>
        </div>
    </section>
    <?php } ?>
</div>
<?php } ?>

<section class="card">
    <h2>추천 도서</h2>
    <div class="book-showcase">
        <?php foreach ($books as $book) { ?>
        <?php $imagePath = !empty($book['image_path']) ? $book['image_path'] : 'assets/images/books/books1.jpg'; ?>
        <article class="book-card">
            <img src="<?php echo e($imagePath); ?>" alt="<?php echo e($book['title']); ?>" class="book-card-image">
            <div class="book-card-body">
                <h3><?php echo e($book['title']); ?></h3>
                <p>저자: <?php echo e($book['author']); ?></p>
                <p>출판사: <?php echo e($book['publisher']); ?></p>
                <p>발행년: <?php echo e($book['publish_year']); ?></p>
            </div>
        </article>
        <?php } ?>
    </div>
</section>
