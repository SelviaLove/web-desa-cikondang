<?php
include 'database.php';

// Query untuk menghitung jumlah laki-laki dan perempuan
$sql = "SELECT jenis_kelamin, COUNT(*) AS jumlah FROM data_penduduk GROUP BY jenis_kelamin";
$result = $conn->query($sql);

$data = [
    'labels' => [],
    'jumlah' => []
];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data['labels'][] = $row['jenis_kelamin'];
        $data['jumlah'][] = (int)$row['jumlah'];
    }
} else {
    // Jika tidak ada data
    $data['labels'] = ['Laki-laki', 'Perempuan'];
    $data['jumlah'] = [0, 0];
}

$conn->close();

echo json_encode($data);



?>