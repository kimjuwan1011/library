<?php
require_once dirname(__DIR__) . '/controller/MainController.php';
require_once dirname(__DIR__) . '/controller/UserController.php';
require_once dirname(__DIR__) . '/controller/BookController.php';
require_once dirname(__DIR__) . '/controller/SeatController.php';
require_once dirname(__DIR__) . '/controller/PopupController.php';
require_once dirname(__DIR__) . '/controller/AdminController.php';

$database = DBConnection::getInstance();
$db = $database->getConnection();

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : '';

$mainController = new MainController($db);
$userController = new UserController($db);
$bookController = new BookController($db);
$seatController = new SeatController($db);
$popupController = new PopupController($db);
$adminController = new AdminController($db);

switch ($page) {
    case 'home':
        $mainController->home();
        break;
    case 'library_status':
        $mainController->libraryStatus();
        break;
    case 'books':
        if ($action === 'rent' && is_post()) {
            $bookController->rent();
        } elseif ($action === 'return' && is_post()) {
            $bookController->returnBook();
        } else {
            $bookController->index();
        }
        break;
    case 'seats':
        if ($action === 'reserve' && is_post()) {
            $seatController->reserve();
        } elseif ($action === 'cancel' && is_post()) {
            $seatController->cancel();
        } else {
            $seatController->index();
        }
        break;
    case 'mypage':
        $userController->mypage();
        break;
    case 'login':
        if (is_post()) {
            $userController->login();
        } else {
            $userController->loginForm();
        }
        break;
    case 'signup':
        if (is_post()) {
            $userController->signup();
        } else {
            $userController->signupForm();
        }
        break;
    case 'logout':
        $userController->logout();
        break;
    case 'admin_dashboard':
        $adminController->dashboard();
        break;
    case 'admin_books':
        if ($action === 'create' && is_post()) {
            $adminController->createBook();
        } else {
            $adminController->books();
        }
        break;
    case 'admin_works':
        if ($action === 'return-rental' && is_post()) {
            $adminController->returnRental();
        } elseif ($action === 'cancel-reservation' && is_post()) {
            $adminController->cancelReservation();
        } else {
            $adminController->works();
        }
        break;
    case 'admin_popups':
        if ($action === 'create' && is_post()) {
            $adminController->createPopup();
        } elseif ($action === 'update' && is_post()) {
            $adminController->updatePopup();
        } elseif ($action === 'delete' && is_post()) {
            $adminController->deletePopup();
        } else {
            $adminController->popups();
        }
        break;
    default:
        $mainController->home();
        break;
}
