<?php
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function route_map($isManage = false) {
    if ($isManage) {
        return array(
            'admin_dashboard' => '',
            'admin_books' => 'books',
            'admin_works' => 'works',
            'admin_popups' => 'popups',
        );
    }

    return array(
        'home' => '',
        'library_status' => 'library-status',
        'books' => 'books',
        'seats' => 'seats',
        'mypage' => 'mypage',
        'login' => 'login',
        'signup' => 'signup',
        'logout' => 'logout',
    );
}

function route_base_path($isManage = false) {
    return $isManage ? '/manage' : '';
}

function page_url($page, $action = '', $params = array(), $isManage = false) {
    $routes = route_map($isManage);
    $slug = isset($routes[$page]) ? $routes[$page] : '';
    $segments = array();

    if ($slug !== '') {
        $segments[] = rawurlencode($slug);
    }
    if ($action !== '') {
        $segments[] = rawurlencode($action);
    }

    $path = route_base_path($isManage);
    if (!empty($segments)) {
        $path .= '/' . implode('/', $segments);
    } elseif ($isManage) {
        $path .= '/';
    }

    if ($path === '') {
        $path = '/';
    }

    if (!empty($params)) {
        return $path . '?' . http_build_query($params);
    }

    return $path;
}

function redirect_to($url) {
    header('Location: ' . $url);
    exit;
}

function redirect_to_page($page, $action = '', $params = array(), $isManage = false) {
    redirect_to(page_url($page, $action, $params, $isManage));
}

function resolve_route($isManage = false) {
    $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $basePath = route_base_path($isManage);

    if ($basePath !== '' && strpos($requestPath, $basePath) === 0) {
        $requestPath = substr($requestPath, strlen($basePath));
    }

    $requestPath = trim($requestPath, '/');
    $segments = $requestPath === '' ? array() : explode('/', $requestPath);

    if (!$isManage && isset($segments[0]) && $segments[0] === 'home') {
        return array('page' => 'home', 'action' => '', 'redirect' => '/');
    }

    $routes = array_flip(route_map($isManage));
    $slug = isset($segments[0]) ? $segments[0] : '';

    if (array_key_exists($slug, $routes)) {
        $page = $routes[$slug];
    } else {
        $page = $isManage ? 'admin_dashboard' : 'home';
    }

    return array(
        'page' => $page,
        'action' => isset($segments[1]) ? $segments[1] : '',
        'redirect' => '',
    );
}

function is_post() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function current_user() {
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

function is_logged_in() {
    return isset($_SESSION['user']);
}

function is_admin() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        flash_set('error', '로그인이 필요합니다.');
        redirect_to(page_url('home', '', array('modal' => 'login')));
    }
}

function require_admin() {
    if (!is_admin()) {
        flash_set('error', '관리자 로그인 후 이용해주세요.');
        redirect_to(page_url('home', '', array('modal' => 'login')));
    }
}

function flash_set($key, $message) {
    $_SESSION['flash'][$key] = $message;
}

function flash_get($key) {
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }
    $message = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $message;
}
