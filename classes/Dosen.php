<?php
require_once "User.php";

class Dosen extends User {
    private $nidn;

    public function __construct($nama, $nidn) {
        parent::__construct($nama);
        $this->nidn = $nidn;
    }

    public function getNidn() {
        return $this->nidn;
    }

    public function getRole() {
        return "Dosen";
    }
}