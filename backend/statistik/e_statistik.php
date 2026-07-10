<?php
include '../database.php';

// ambil data sesuai id dari URL (saat pertama kali buka form edit)
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM statistik_dusun WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows == 0) {
        die("Data tidak ditemukan!");
    }

    $data = $result->fetch_assoc();
}

// update data jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']); // ambil ID dari hidden input

    $dusun         = $_POST['dusun'];
    $belum_sekolah = $_POST['belum_sekolah'];
    $tamat_sd      = $_POST['tamat_sd'];
    $tamat_smp     = $_POST['tamat_smp'];
    $tamat_sma     = $_POST['tamat_sma'];
    $diploma_ii    = $_POST['diploma_ii'];
    $diploma_iii   = $_POST['diploma_iii'];
    $s1            = $_POST['s1'];
    $s2            = $_POST['s2'];
    $s3            = $_POST['s3'];

    $pns           = $_POST['pns'];
    $karyawan      = $_POST['karyawan'];
    $buruh         = $_POST['buruh'];
    $petani        = $_POST['petani'];
    $peternak      = $_POST['peternak'];
    $wiraswasta    = $_POST['wiraswasta'];
    $pelajar       = $_POST['pelajar'];
    $tidak_bekerja = $_POST['tidak_bekerja'];

    $islam   = $_POST['islam'];
    $kristen = $_POST['kristen'];
    $hindu   = $_POST['hindu'];
    $budha   = $_POST['budha'];

    $sql_update = "UPDATE statistik_dusun SET 
        dusun='$dusun',
        belum_sekolah='$belum_sekolah',
        tamat_sd='$tamat_sd',
        tamat_smp='$tamat_smp',
        tamat_sma='$tamat_sma',
        diploma_ii='$diploma_ii',
        diploma_iii='$diploma_iii',
        s1='$s1', s2='$s2', s3='$s3',
        pns='$pns', karyawan='$karyawan', buruh='$buruh',
        petani='$petani', peternak='$peternak', wiraswasta='$wiraswasta',
        pelajar='$pelajar', tidak_bekerja='$tidak_bekerja',
        islam='$islam', kristen='$kristen', hindu='$hindu', budha='$budha'
        WHERE id=$id";

    if ($conn->query($sql_update) === TRUE) {
        echo "<script>
                alert('Data berhasil diperbarui!');
                window.location.href='r_statistik.php';
              </script>";
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Statistik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
        }
        .sidebar-hidden {
            margin-left: -250px;
        }
        .content-expanded {
            margin-left: 0;
        }
    </style>
</head>
<body class="bg-light">

    <?php include '../templates/nav.php'; ?>

    <div class="content" id="content">
        <div class="container mt-5">
            <h3 class="mb-4">Edit Data Statistik - Dusun <?= $data['dusun'] ?></h3>
            <form action="e_statistik.php" method="POST">
                <!-- hidden input id -->
                <input type="hidden" name="id" value="<?= $data['id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Dusun</label>
                    <input type="text" name="dusun" class="form-control" value="<?= $data['dusun'] ?>" required>
                </div>

                <h5>Pendidikan</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label>Belum Sekolah</label>
                        <input type="number" name="belum_sekolah" class="form-control" value="<?= $data['belum_sekolah'] ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>SD</label>
                        <input type="number" name="tamat_sd" class="form-control" value="<?= $data['tamat_sd'] ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>SMP</label>
                        <input type="number" name="tamat_smp" class="form-control" value="<?= $data['tamat_smp'] ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>SMA</label>
                        <input type="number" name="tamat_sma" class="form-control" value="<?= $data['tamat_sma'] ?>">
                    </div>
                </div>

                <h5>Pekerjaan</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label>PNS/TNI/Polri</label>
                        <input type="number" name="pns" class="form-control" value="<?= $data['pns'] ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Karyawan</label>
                        <input type="number" name="karyawan" class="form-control" value="<?= $data['karyawan'] ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Buruh</label>
                        <input type="number" name="buruh" class="form-control" value="<?= $data['buruh'] ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Petani</label>
                        <input type="number" name="petani" class="form-control" value="<?= $data['petani'] ?>">
                    </div>
                </div>

                <h5>Agama</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label>Islam</label>
                        <input type="number" name="islam" class="form-control" value="<?= $data['islam'] ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Kristen</label>
                        <input type="number" name="kristen" class="form-control" value="<?= $data['kristen'] ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Hindu</label>
                        <input type="number" name="hindu" class="form-control" value="<?= $data['hindu'] ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Budha</label>
                        <input type="number" name="budha" class="form-control" value="<?= $data['budha'] ?>">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="tampil_data.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
