<?php
include 'database.php';

// Ambil id_desa dari parameter GET
$id_desa = isset($_GET['id']) ? intval($_GET['id']) : 0;


// Pendidikan

$pendidikan = [
    "labels" => ["Belum Sekolah", "Tamat SD", "Tamat SMP", "Tamat SMA", "Diploma II", "Diploma III", "S1", "S2", "S3"],
    "jumlah" => []
];

$sql = "SELECT * FROM statistik_dusun";
if ($id_desa > 0) {
    $sql .= " WHERE id = $id_desa";
}
$result = mysqli_query($conn, $sql);

$total_pendidikan = ["Belum Sekolah"=>0,"Tamat SD"=>0,"Tamat SMP"=>0,"Tamat SMA"=>0,"Diploma II"=>0,"Diploma III"=>0,"S1"=>0,"S2"=>0,"S3"=>0];

while ($row = mysqli_fetch_assoc($result)) {
    $total_pendidikan["Belum Sekolah"] += $row["belum_sekolah"];
    $total_pendidikan["Tamat SD"]      += $row["tamat_sd"];
    $total_pendidikan["Tamat SMP"]     += $row["tamat_smp"];
    $total_pendidikan["Tamat SMA"]     += $row["tamat_sma"];
    $total_pendidikan["Diploma II"]    += $row["diploma_ii"];
    $total_pendidikan["Diploma III"]   += $row["diploma_iii"];
    $total_pendidikan["S1"]            += $row["s1"];
    $total_pendidikan["S2"]            += $row["s2"];
    $total_pendidikan["S3"]            += $row["s3"];
}

$pendidikan["jumlah"] = array_values($total_pendidikan);



// Pekerjaan

$pekerjaan = [
    "labels" => ["PNS", "Karyawan", "Petani", "Wiraswasta", "Dll"],
    "jumlah" => []
];

$sql = "SELECT * FROM statistik_dusun";
if ($id_desa > 0) {
    $sql .= " WHERE id = $id_desa";
}
$result = mysqli_query($conn, $sql);

$total_pekerjaan = ["PNS"=>0, "Karyawan"=>0, "Petani"=>0, "Wiraswasta"=>0, "Dll"=>0];

while ($row = mysqli_fetch_assoc($result)) {
    $total_pekerjaan["PNS"]        += $row["pns"];
    $total_pekerjaan["Karyawan"]   += $row["karyawan"];
    $total_pekerjaan["Petani"]     += $row["petani"];
    $total_pekerjaan["Wiraswasta"] += $row["wiraswasta"];
    if (isset($row["lainnya"])) {
        $total_pekerjaan["Dll"] += $row["lainnya"];
    }
}

$pekerjaan["jumlah"] = array_values($total_pekerjaan);



// Agama (kalau )

$agama = [
    "labels" => ["Islam", "Kristen", "Hindu", "Budha"],
    "jumlah" => []
];

$sql = "SELECT * FROM statistik_dusun";
if ($id_desa > 0) {
    $sql .= " WHERE id = $id_desa";
}
$result = mysqli_query($conn, $sql);

$total_agama = ["Islam"=>0,"Kristen"=>0,"Hindu"=>0,"Budha"=>0];

while ($row = mysqli_fetch_assoc($result)) {
    $total_agama["Islam"]    += $row["islam"];
    $total_agama["Kristen"]  += $row["kristen"];
    $total_agama["Hindu"]    += $row["hindu"];
    $total_agama["Budha"]    += $row["budha"];
}

$agama["jumlah"] = array_values($total_agama);




// Kirim JSON

echo json_encode([
    "pendidikan" => $pendidikan,
    "pekerjaan"  => $pekerjaan,
    "agama"      => $agama
]);

$conn->close();
?>
