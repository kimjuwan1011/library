<?php
require_once dirname(__DIR__) . '/models/Popup.php';

class PopupController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function activeList() {
        $model = new Popup($this->db);
        return $model->activeList();
    }
}
