<?php
require_once "classes/Mahasiswa.php";
require_once "classes/Dosen.php";
require_once "classes/MataKuliah.php";
require_once "classes/Nilai.php";
require_once "classes/CetakLaporan.php";

class KHS implements CetakLaporan {
    private $mahasiswa;
    private $data = [];

    public function __construct($mahasiswa) {
        $this->mahasiswa = $mahasiswa;
    }

    public function tambahData($matkul, $nilai) {
        $this->data[] = [
            "matkul" => $matkul,
            "nilai" => $nilai
        ];
    }

    public function hitungIPK() {
        $total = 0;
        $sksTotal = 0;

        foreach ($this->data as $d) {
            $bobot = $d['nilai']->getBobot();
            $sks = $d['matkul']->getSks();

            $total += $bobot * $sks;
            $sksTotal += $sks;
        }

        return $total / $sksTotal;
    }

    public function cetak() {
        echo "<h2>KHS Mahasiswa</h2>";
        echo "<p>Nama: ".$this->mahasiswa->getNama()."</p>";
        echo "<p>NIM: ".$this->mahasiswa->getNim()."</p>";

        echo "<table>
                <tr>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Nilai</th>
                </tr>";

        foreach ($this->data as $d) {
            echo "<tr>
                    <td>".$d['matkul']->getNama()."</td>
                    <td>".$d['matkul']->getSks()."</td>
                    <td>".$d['nilai']->getNilai()."</td>
                  </tr>";
        }

        echo "</table>";

        echo "<h3>IPK: ".number_format($this->hitungIPK(),2)."</h3>";
    }
}

// DATA DUMMY (tanpa database)
$mhs = new Mahasiswa("Rivena", "12345");

$mk1 = new MataKuliah("Pemrograman OOP", 3);
$mk2 = new MataKuliah("Basis Data", 2);

$n1 = new Nilai(90);
$n2 = new Nilai(80);

$khs = new KHS($mhs);
$khs->tambahData($mk1, $n1);
$khs->tambahData($mk2, $n2);
?>

<!DOCTYPE html>
<html>
<head>
    <title>SIAKAD MINI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>SIAKAD MINI (PHP OOP)</h1>

<?php
$khs->cetak();
?>

</body>
</html>