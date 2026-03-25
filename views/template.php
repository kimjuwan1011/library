<?php
$isManage = strpos($_SERVER['PHP_SELF'], '/manage/') !== false;
$cssPath = dirname(__DIR__) . '/assets/css/style.css';
$jsPath = dirname(__DIR__) . '/assets/js/app.js';
$assetVersion = max(
    file_exists($cssPath) ? filemtime($cssPath) : time(),
    file_exists($jsPath) ? filemtime($jsPath) : time()
);
$activeAuthModal = '';
if (!$isManage) {
    if (isset($authModal) && in_array($authModal, array('login', 'signup'), true)) {
        $activeAuthModal = $authModal;
    } elseif (isset($_GET['modal']) && in_array($_GET['modal'], array('login', 'signup'), true)) {
        $activeAuthModal = $_GET['modal'];
    }
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <link rel="stylesheet" href="<?php echo ($isManage ? '../assets/css/style.css' : 'assets/css/style.css') . '?v=' . $assetVersion; ?>">
</head>
<body data-auth-modal="<?php echo e($activeAuthModal); ?>">
    <?php include dirname(__FILE__) . '/components/Navbar.php'; ?>
    <main class="container">
        <?php $successMessage = flash_get('success'); $errorMessage = flash_get('error'); $dialogMessage = flash_get('dialog'); $alertMessage = flash_get('alert'); ?>
        <?php if ($successMessage) { ?>
            <div class="alert success"><?php echo e($successMessage); ?></div>
        <?php } ?>
        <?php if ($errorMessage) { ?>
            <div class="alert error"><?php echo e($errorMessage); ?></div>
        <?php } ?>
        <?php include $viewFile; ?>
    </main>

    <?php if (!$isManage) { ?>
    <div class="auth-layer" id="auth-layer" <?php echo $activeAuthModal === '' ? 'hidden' : ''; ?>>
        <div class="auth-backdrop" data-auth-close></div>
        <div class="auth-panel">
            <button type="button" class="auth-close" data-auth-close>&times;</button>
            <div class="auth-tabs">
                <button type="button" class="auth-tab<?php echo $activeAuthModal !== 'signup' ? ' is-active' : ''; ?>" data-auth-target="login">로그인</button>
                <button type="button" class="auth-tab<?php echo $activeAuthModal === 'signup' ? ' is-active' : ''; ?>" data-auth-target="signup">회원가입</button>
            </div>
            <section class="auth-form<?php echo $activeAuthModal !== 'signup' ? ' is-active' : ''; ?>" data-auth-form="login">
                <h2>로그인</h2>
                <form method="post" action="<?php echo e(page_url('login')); ?>" class="form-grid">
                    <label>아이디<input type="text" name="user_id" required></label>
                    <label>비밀번호<input type="password" name="password" required></label>
                    <button type="submit">로그인</button>
                </form>
            </section>
            <section class="auth-form<?php echo $activeAuthModal === 'signup' ? ' is-active' : ''; ?>" data-auth-form="signup">
                <h2>회원가입</h2>
                <form method="post" action="<?php echo e(page_url('signup')); ?>" class="form-grid">
                    <label>아이디<input type="text" name="user_id" required></label>
                    <label>비밀번호<input type="password" name="password" required></label>
                    <label>이름<input type="text" name="name" required></label>
                    <button type="submit">회원가입</button>
                </form>
            </section>
        </div>
    </div>
    <?php } ?>

    <?php if (is_array($dialogMessage) && !empty($dialogMessage['message'])) { ?>
    <div class="message-dialog-layer">
        <div class="message-dialog-backdrop"></div>
        <div class="message-dialog">
            <h2>안내</h2>
            <p><?php echo e($dialogMessage['message']); ?></p>
            <a href="<?php echo e(!empty($dialogMessage['redirect_url']) ? $dialogMessage['redirect_url'] : page_url('home')); ?>" class="nav-button message-dialog-button">
                <?php echo e(!empty($dialogMessage['button_label']) ? $dialogMessage['button_label'] : '확인'); ?>
            </a>
        </div>
    </div>
    <?php } ?>

    <?php include dirname(__FILE__) . '/components/Footer.php'; ?>
    <div class="ui-tooltip" id="ui-tooltip" hidden></div>
    <?php if ($alertMessage) { ?>
    <script>alert(<?php echo json_encode($alertMessage, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>);</script>
    <?php } ?>
    <script src="<?php echo ($isManage ? '../assets/js/app.js' : 'assets/js/app.js') . '?v=' . $assetVersion; ?>"></script>
</body>
</html>
