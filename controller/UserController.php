<?php
require_once dirname(__DIR__) . '/models/User.php';
require_once dirname(__DIR__) . '/models/BookRental.php';
require_once dirname(__DIR__) . '/models/SeatReservation.php';
require_once dirname(__DIR__) . '/models/Popup.php';
require_once dirname(__DIR__) . '/models/Book.php';

class UserController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function loginForm() {
        $this->renderHomeWithAuthModal('login');
    }

    public function signupForm() {
        $this->renderHomeWithAuthModal('signup');
    }

    public function signup() {
        $userId = isset($_POST['user_id']) ? trim($_POST['user_id']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';

        if ($userId === '' || $password === '' || $name === '') {
            flash_set('error', '회원가입 정보를 모두 입력해주세요.');
            redirect_to(page_url('home', '', array('modal' => 'signup')));
        }

        $userModel = new User($this->db);
        if ($userModel->findByUserId($userId)) {
            flash_set('dialog', array(
                'message' => '이미 가입된 회원입니다.',
                'button_label' => '확인',
                'redirect_url' => page_url('home')
            ));
            redirect_to_page('home');
        }

        $userModel->create(array(
            'user_id' => $userId,
            'password' => $password,
            'name' => $name,
            'phone' => ''
        ));

        flash_set('alert', '회원가입이 완료되었습니다.');
        redirect_to_page('home');
    }

    public function login() {
        $userId = isset($_POST['user_id']) ? trim($_POST['user_id']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';

        $userModel = new User($this->db);
        $user = $userModel->findByUserId($userId);
        if (!$user || !password_verify($password, $user['password'])) {
            flash_set('alert', '아이디 또는 비밀번호가 올바르지 않습니다.');
            redirect_to(page_url('home', '', array('modal' => 'login')));
        }

        $_SESSION['user'] = $user;

        if ($user['role'] === 'admin') {
            redirect_to('/manage');
        }

        redirect_to_page('home');
    }

    public function logout() {
        unset($_SESSION['user']);
        flash_set('alert', '로그아웃되었습니다.');
        redirect_to_page('home');
    }

    public function mypage() {
        require_login();
        $rentalModel = new BookRental($this->db);
        $seatReservationModel = new SeatReservation($this->db);
        $rentals = $rentalModel->activeByUser($_SESSION['user']['user_no']);
        $reservations = $seatReservationModel->activeByUser($_SESSION['user']['user_no']);
        $pageTitle = '마이페이지';
        $viewFile = dirname(__DIR__) . '/views/mypage.php';
        include dirname(__DIR__) . '/views/template.php';
    }

    private function renderHomeWithAuthModal($authModal) {
        $popupModel = new Popup($this->db);
        $bookModel = new Book($this->db);
        $popups = $popupModel->activeList();
        $books = array_slice($bookModel->all(), 0, 4);
        $pageTitle = $authModal === 'signup' ? '회원가입' : '로그인';
        $viewFile = dirname(__DIR__) . '/views/home.php';
        include dirname(__DIR__) . '/views/template.php';
    }
}
