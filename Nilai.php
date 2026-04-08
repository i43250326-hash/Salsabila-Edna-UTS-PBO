<?php
class Nilai {
    private $data = [];

    public function tambah($matkul, $nilai) {
        $this->data[] = [
            "matkul" => $matkul,
            "nilai" => $nilai
        ];
    }

    public function getData() {
        return $this->data;
    }

    public function hitungIPK() {
        $total = 0;
        $totalSks = 0;

        foreach ($this->data as $d) {
            $total += $d['nilai'] * $d['matkul']->getSks();
            $totalSks += $d['matkul']->getSks();
        }

        return $totalSks ? round($total / $totalSks, 2) : 0;
    }
}