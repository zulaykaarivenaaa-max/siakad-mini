<?php
class Nilai {
    private $nilai;

    public function __construct($nilai) {
        $this->nilai = $nilai;
    }

    public function getNilai() {
        return $this->nilai;
    }

    public function getBobot() {
        if ($this->nilai >= 85) return 4;
        elseif ($this->nilai >= 75) return 3;
        elseif ($this->nilai >= 65) return 2;
        else return 1;
    }
}