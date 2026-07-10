<?php 
header('Content-Type: application/json');

include 'database.php';

// Query untuk mengambil tanggal lahir
$sql = "SELECT tanggal_lahir FROM data_penduduk";
$result = $conn->query($sql);

$kelompok_usia = [
    '0-4' => 0,
    '5-11' => 0,
    '12-25' => 0,
    '26-45' => 0,
    '46-65' => 0,
    '66+' => 0
];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $tgl_lahir = new DateTime($row['tanggal_lahir']);
        $sekarang = new DateTime();
        $usia = $tgl_lahir->diff($sekarang)->y; // Menghitung usia dalam tahun

        // Mengelompokkan usia
        if ($usia >= 0 && $usia <= 4) {
            $kelompok_usia['0-4']++;
        } elseif ($usia >= 5 && $usia <= 11) {
            $kelompok_usia['5-11']++;
        } elseif ($usia >= 12 && $usia <= 25) {
            $kelompok_usia['12-25']++;
        } elseif ($usia >= 26 && $usia <= 45) {
            $kelompok_usia['26-45']++;
        } elseif ($usia >= 46 && $usia <= 65) {
            $kelompok_usia['46-65']++;
        } else {
            $kelompok_usia['66+']++;
        }
    }
}

// Mengubah hasil ke format JSON
$data = [
    'labels' => array_keys($kelompok_usia),
    'jumlah' => array_values($kelompok_usia)
];

echo json_encode($data);

$conn->close();
?>