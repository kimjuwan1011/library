<?php
$isManage = strpos($_SERVER['PHP_SELF'], '/manage/') !== false;
$user = current_user();
?>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?php echo e($isManage ? page_url('admin_dashboard', '', array(), true) : page_url('home')); ?>" class="logo">LIBRARY</a>
        <nav class="nav">
            <?php if ($isManage) { ?>
                <a href="<?php echo e(page_url('admin_dashboard', '', array(), true)); ?>">대시보드</a>
                <a href="<?php echo e(page_url('admin_books', '', array(), true)); ?>">신규도서등록</a>
                <a href="<?php echo e(page_url('admin_works', '', array(), true)); ?>">업무조회</a>
                <a href="<?php echo e(page_url('admin_popups', '', array(), true)); ?>">팝업관리</a>
                <a href="<?php echo e(page_url('logout')); ?>" class="nav-button secondary">로그아웃</a>
            <?php } else { ?>
                <a href="<?php echo e(page_url('home')); ?>">메인</a>
                <a href="<?php echo e(page_url('library_status')); ?>">도서관현황</a>
                <a href="<?php echo e(page_url('books')); ?>">자료실</a>
                <a href="<?php echo e(page_url('seats')); ?>">열람실예약</a>
                <?php if ($user) { ?>
                    <a href="<?php echo e(page_url('mypage')); ?>">마이페이지</a>
                    <?php if (is_admin()) { ?>
                        <a href="<?php echo e(page_url('admin_dashboard', '', array(), true)); ?>">관리자</a>
                    <?php } ?>
                    <span class="user-chip"><?php echo e($user['name']); ?> (<?php echo e($user['user_id']); ?>)</span>
                    <a href="<?php echo e(page_url('logout')); ?>" class="nav-button secondary">로그아웃</a>
                <?php } else { ?>
                    <a href="<?php echo e(page_url('home', '', array('modal' => 'login'))); ?>" class="nav-button secondary" data-auth-trigger="login">로그인</a>
                    <a href="<?php echo e(page_url('home', '', array('modal' => 'signup'))); ?>" class="nav-button" data-auth-trigger="signup">회원가입</a>
                <?php } ?>
            <?php } ?>
        </nav>
    </div>
</header>
