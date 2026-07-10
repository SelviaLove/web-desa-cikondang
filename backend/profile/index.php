<?php
include '../database.php';

// Ambil data visi & misi dari database
$visi = "";
$misi = [];

$sql = "SELECT * FROM visi_misi ORDER BY type, id ASC";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if ($row['type'] === 'visi') {
            $visi = $row['isi'];
        } else {
            $misi[] = $row['isi'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Visi & Misi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .remove-btn {
            cursor: pointer;
            color: red;
            font-weight: bold;
        }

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

<body>

    <?php include '../templates/nav.php'; ?>

    <div class="content">
        <h2 class="text-center mb-4">Visi & Misi Desa</h2>

        <!-- Card Visi -->
        <div class="card shadow-sm border-success mb-4">
            <div class="card-body">
                <h4 class="card-title text-success">Visi</h4>
                <p class="card-text">
                    <?= !empty($visi) ? nl2br(htmlspecialchars($visi)) : "Belum ada visi."; ?>
                </p>
            </div>
        </div>

        <!-- Card Misi -->
        <div class="card shadow-sm border-primary">
            <div class="card-body">
                <h4 class="card-title text-primary">Misi</h4>
                <?php if (!empty($misi)): ?>
                    <ol class="list-group list-group-numbered">
                        <?php foreach ($misi as $isi_misi): ?>
                            <li class="list-group-item"><?= htmlspecialchars($isi_misi); ?></li>
                        <?php endforeach; ?>
                    </ol>
                <?php else: ?>
                    <p class="card-text">Belum ada misi.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const content = document.getElementById('content');
        toggleBtn.addEventListener('click', () => {
            content.classList.toggle('content-expanded');
        });
    </script>

</body>
</html>