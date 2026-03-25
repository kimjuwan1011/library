<?php
require_once dirname(__DIR__) . '/models/Book.php';
require_once dirname(__DIR__) . '/models/BookRental.php';

class BookController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function index() {
        $bookModel = new Book($this->db);
        try {
            $bookModel->syncCatalogFromFiles();
        } catch (Exception $e) {
            // Keep the existing DB listing available even if JSON sync fails.
        }
        $books = $bookModel->allForListing(is_logged_in() ? $_SESSION['user']['user_no'] : 0);
        $pageTitle = '자료실';
        $viewFile = dirname(__DIR__) . '/views/books.php';
        include dirname(__DIR__) . '/views/template.php';
    }

    public function rent() {
        require_login();
        $bookNo = (int)$_POST['book_no'];
        $bookModel = new Book($this->db);
        $rentalModel = new BookRental($this->db);
        $book = $bookModel->find($bookNo);

        if (!$book || (int)$book['available_quantity'] < 1) {
            flash_set('alert', '대출 가능한 도서가 없습니다.');
            redirect_to_page('books');
        }

        $this->db->beginTransaction();
        try {
            if (!$bookModel->decreaseAvailable($bookNo)) {
                throw new Exception('대출 가능한 도서가 없습니다.');
            }
            $rentalModel->create($_SESSION['user']['user_no'], $bookNo);
            $this->db->commit();
            flash_set('alert', '도서 대출이 완료되었습니다.');
        } catch (Exception $e) {
            $this->db->rollBack();
            flash_set('alert', $e->getMessage());
        }

        redirect_to_page('books');
    }

    public function returnBook() {
        require_login();
        $rentalNo = (int)$_POST['rental_no'];
        $rentalModel = new BookRental($this->db);
        $bookModel = new Book($this->db);
        $rental = $rentalModel->find($rentalNo);

        if (!$rental || $rental['status'] !== 'rented') {
            flash_set('alert', '반납 대상이 존재하지 않습니다.');
            redirect_to_page('mypage');
        }

        $this->db->beginTransaction();
        try {
            if (!$rentalModel->markReturnedByUser($rentalNo, $_SESSION['user']['user_no'])) {
                throw new Exception('반납할 수 없는 도서입니다.');
            }
            $bookModel->increaseAvailable($rental['book_no']);
            $this->db->commit();
            flash_set('alert', '도서 반납이 완료되었습니다.');
        } catch (Exception $e) {
            $this->db->rollBack();
            flash_set('alert', $e->getMessage());
        }

        redirect_to_page('mypage');
    }
}
