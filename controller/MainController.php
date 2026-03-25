<?php
require_once dirname(__DIR__) . '/models/Popup.php';
require_once dirname(__DIR__) . '/models/LibraryStatus.php';
require_once dirname(__DIR__) . '/models/Book.php';

class MainController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function home() {
        $popupModel = new Popup($this->db);
        $bookModel = new Book($this->db);
        $popups = $popupModel->activeList();
        $books = array_slice($bookModel->all(), 0, 4);
        $pageTitle = '도서관 메인';
        $viewFile = dirname(__DIR__) . '/views/home.php';
        include dirname(__DIR__) . '/views/template.php';
    }

    public function libraryStatus() {
        $statusModel = new LibraryStatus($this->db);
        $pageData = $statusModel->getPageData();
        $rows = $pageData['rows'];
        $regionStats = $pageData['regionStats'];
        $totals = $pageData['totals'];
        $svgPath = dirname(__DIR__) . '/assets/images/southKoreaHigh.svg';
        $svgMapMarkup = file_exists($svgPath) ? file_get_contents($svgPath) : '';
        $svgMapMarkup = preg_replace('/^\xEF\xBB\xBF/', '', $svgMapMarkup);
        $svgMapMarkup = preg_replace('/<\?xml.*?\?>/s', '', $svgMapMarkup);
        $svgMapMarkup = preg_replace('/<!DOCTYPE.*?>/s', '', $svgMapMarkup);
        $svgMapMarkup = preg_replace('/\sonclick="[^"]*"/', '', $svgMapMarkup);
        $svgMapMarkup = preg_replace('/<svg\b/', '<svg viewBox="0 0 400 820" width="400" height="820" preserveAspectRatio="xMidYMid meet"', $svgMapMarkup, 1);
        $pageTitle = '도서관 현황';
        $viewFile = dirname(__DIR__) . '/views/libraryStatus.php';
        include dirname(__DIR__) . '/views/template.php';
    }
}
