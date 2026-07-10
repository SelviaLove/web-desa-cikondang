<?php
include '../database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $visi = $_POST['visi'];
    $misi = $_POST['misi'];

    // Hapus data lama dulu (opsional, jika cuma satu visi-misi aktif)
    $conn->query("DELETE FROM visi_misi");

    // Simpan visi
    if (!empty($visi)) {
        $stmt = $conn->prepare("INSERT INTO visi_misi (type, isi) VALUES ('visi', ?)");
        $stmt->bind_param("s", $visi);
        $stmt->execute();
    }

    // Simpan misi
    foreach ($misi as $isi_misi) {
        if (!empty(trim($isi_misi))) {
            $stmt = $conn->prepare("INSERT INTO visi_misi (type, isi) VALUES ('misi', ?)");
            $stmt->bind_param("s", $isi_misi);
            $stmt->execute();
        }
    }

    header("Location: kelola.php");
}
?>
