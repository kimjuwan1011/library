<?php
require_once dirname(__DIR__) . '/models/Book.php';
require_once dirname(__DIR__) . '/models/BookRental.php';
require_once dirname(__DIR__) . '/models/SeatReservation.php';
require_once dirname(__DIR__) . '/models/Popup.php';

class AdminController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function dashboard() {
        require_admin();
        $bookModel = new Book($this->db);
        $popupModel = new Popup($this->db);
        $rentalModel = new BookRental($this->db);
        $seatReservationModel = new SeatReservation($this->db);

        $books = $bookModel->all();
        $popups = $popupModel->all();
        $rentals = $rentalModel->allForAdmin();
        $reservations = $seatReservationModel->allForAdmin();

        $pageTitle = '관리자 대시보드';
        $viewFile = dirname(__DIR__) . '/views/adminDashboard.php';
        include dirname(__DIR__) . '/views/template.php';
    }

    public function books() {
        require_admin();
        $bookModel = new Book($this->db);
        $books = $bookModel->all();
        $pageTitle = '신규도서등록';
        $viewFile = dirname(__DIR__) . '/views/adminBooks.php';
        include dirname(__DIR__) . '/views/template.php';
    }

    public function createBook() {
        require_admin();

        if (!isset($_FILES['image_file']) || $_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
            flash_set('error', '도서 이미지를 업로드해주세요.');
            redirect_to_page('admin_books', '', array(), true);
        }

        $imagePath = $this->storeUpload($_FILES['image_file'], 'books');
        if ($imagePath === '') {
            flash_set('error', 'jpg, jpeg, png 이미지 파일만 업로드할 수 있습니다.');
            redirect_to_page('admin_books', '', array(), true);
        }

        $bookModel = new Book($this->db);
        $bookModel->create(array(
            'title' => $_POST['title'],
            'author' => $_POST['author'],
            'publisher' => $_POST['publisher'],
            'category' => isset($_POST['category']) ? $_POST['category'] : '도서',
            'publish_year' => $_POST['publish_year'],
            'price' => $_POST['price'],
            'quantity' => $_POST['quantity'],
            'description' => isset($_POST['description']) ? $_POST['description'] : '',
            'image_path' => $imagePath
        ));

        flash_set('success', '도서가 등록되었습니다.');
        redirect_to_page('admin_books', '', array(), true);
    }

    public function works() {
        require_admin();
        $rentalModel = new BookRental($this->db);
        $seatReservationModel = new SeatReservation($this->db);
        $rentals = $rentalModel->allForAdmin();
        $reservations = $seatReservationModel->allForAdmin();
        $pageTitle = '대출/열람실 업무조회';
        $viewFile = dirname(__DIR__) . '/views/adminWorks.php';
        include dirname(__DIR__) . '/views/template.php';
    }

    public function returnRental() {
        require_admin();
        $rentalNo = (int)$_POST['rental_no'];
        $rentalModel = new BookRental($this->db);
        $bookModel = new Book($this->db);
        $rental = $rentalModel->find($rentalNo);

        if (!$rental || $rental['status'] !== 'rented') {
            flash_set('error', '반납할 대출 정보가 없습니다.');
            redirect_to_page('admin_works', '', array(), true);
        }

        $this->db->beginTransaction();
        try {
            $rentalModel->markReturnedByAdmin($rentalNo);
            $bookModel->increaseAvailable($rental['book_no']);
            $this->db->commit();
            flash_set('success', '관리자 반납 처리가 완료되었습니다.');
        } catch (Exception $e) {
            $this->db->rollBack();
            flash_set('error', '반납 처리 중 오류가 발생했습니다.');
        }

        redirect_to_page('admin_works', '', array(), true);
    }

    public function cancelReservation() {
        require_admin();
        $reservationNo = (int)$_POST['reservation_no'];
        $seatReservationModel = new SeatReservation($this->db);
        if ($seatReservationModel->cancelByAdmin($reservationNo)) {
            flash_set('success', '예약이 취소되었습니다.');
        } else {
            flash_set('error', '취소할 수 없는 예약입니다.');
        }
        redirect_to_page('admin_works', '', array(), true);
    }

    public function popups() {
        require_admin();
        $popupModel = new Popup($this->db);
        $popups = $popupModel->all();
        $editingPopup = null;
        if (isset($_GET['popup_no']) && $_GET['popup_no'] !== '') {
            $editingPopup = $popupModel->find((int)$_GET['popup_no']);
        }
        $pageTitle = '팝업관리';
        $viewFile = dirname(__DIR__) . '/views/adminPopups.php';
        include dirname(__DIR__) . '/views/template.php';
    }

    public function createPopup() {
        require_admin();
        $imagePath = '';
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $imagePath = $this->storeUpload($_FILES['image_file'], 'popups');
            if ($imagePath === '') {
                flash_set('error', '팝업 이미지는 jpg, jpeg, png만 업로드할 수 있습니다.');
                redirect_to_page('admin_popups', '', array(), true);
            }
        }

        $popupModel = new Popup($this->db);
        $popupModel->create(array(
            'title' => $_POST['title'],
            'content' => $_POST['content'],
            'start_date' => $_POST['start_date'],
            'end_date' => $_POST['end_date'],
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'image_path' => $imagePath
        ));
        flash_set('success', '팝업이 등록되었습니다.');
        redirect_to_page('admin_popups', '', array(), true);
    }

    public function updatePopup() {
        require_admin();
        $popupModel = new Popup($this->db);
        $popupNo = (int)$_POST['popup_no'];
        $popup = $popupModel->find($popupNo);
        if (!$popup) {
            flash_set('error', '수정할 팝업이 없습니다.');
            redirect_to_page('admin_popups', '', array(), true);
        }

        $imagePath = $popup['image_path'];
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $imagePath = $this->storeUpload($_FILES['image_file'], 'popups');
            if ($imagePath === '') {
                flash_set('error', '팝업 이미지는 jpg, jpeg, png만 업로드할 수 있습니다.');
                redirect_to(page_url('admin_popups', '', array('popup_no' => $popupNo), true));
            }
        }

        $popupModel->update($popupNo, array(
            'title' => $_POST['title'],
            'content' => $_POST['content'],
            'start_date' => $_POST['start_date'],
            'end_date' => $_POST['end_date'],
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'image_path' => $imagePath
        ));

        flash_set('success', '팝업이 수정되었습니다.');
        redirect_to_page('admin_popups', '', array(), true);
    }

    public function deletePopup() {
        require_admin();
        $popupModel = new Popup($this->db);
        $popupModel->delete((int)$_POST['popup_no']);
        flash_set('success', '팝업이 삭제되었습니다.');
        redirect_to_page('admin_popups', '', array(), true);
    }

    private function storeUpload($file, $folder) {
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return '';
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, array('jpg', 'jpeg', 'png'), true)) {
            return '';
        }

        $uploadDir = dirname(__DIR__) . '/assets/uploads/' . $folder;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = $folder . '_' . time() . '_' . mt_rand(1000, 9999) . '.' . $extension;
        $targetPath = $uploadDir . '/' . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            return '';
        }

        return 'assets/uploads/' . $folder . '/' . $fileName;
    }
}
