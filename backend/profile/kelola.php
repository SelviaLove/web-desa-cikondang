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


    <div class="content" id="content">
        <div class="container my-5">
            <h2 class="mb-4 text-center">Kelola Visi & Misi Desa</h2>

            <form action="simpan.php" method="POST">
                <div class="card shadow">
                    <div class="card-body">
                        <table class="table mt-3" id="visiMisiTable">
                            <thead>
                                <tr>
                                    <th style="width:150px;">Jenis</th>
                                    <th>Isi</th>
                                    <th style="width:50px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Visi -->
                                <tr>
                                    <td><strong>Visi</strong></td>
                                    <td>
                                        <textarea name="visi" class="form-control" rows="3"
                                            placeholder="Tuliskan visi desa..."><?= $visi; ?></textarea>
                                    </td>
                                    <td></td>
                                </tr>

                                <!-- Misi -->
                                <?php
                                if (!empty($misi)) {
                                    foreach ($misi as $idx => $isi_misi) {
                                        echo "
                  <tr>
                    <td><strong>Misi " . ($idx + 1) . "</strong></td>
                    <td><input type='text' name='misi[]' class='form-control' value='" . htmlspecialchars($isi_misi, ENT_QUOTES) . "'></td>
                    <td><span class='remove-btn' onclick='removeRow(this)'>&times;</span></td>
                  </tr>";
                                    }
                                } else {
                                    // Jika belum ada misi, tampilkan minimal 1
                                    echo "
              <tr>
                <td><strong>Misi 1</strong></td>
                <td><input type='text' name='misi[]' class='form-control' placeholder='Tuliskan misi pertama'></td>
                <td><span class='remove-btn' onclick='removeRow(this)'>&times;</span></td>
              </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tombol Tambah Misi -->
                <button type="button" class="btn btn-outline-primary mt-3 mb-3" onclick="addMisi()">+ Tambah Misi</button>

                <!-- Tombol Simpan -->
                <div class="text-end">
                    <button type="submit" class="btn btn-success">💾 Simpan</button>
                </div>
            </form>
        </div>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script>
        // Fungsi menambah baris misi baru
        function addMisi() {
            const table = document.getElementById("visiMisiTable").getElementsByTagName("tbody")[0];
            const rowCount = table.rows.length;
            const row = table.insertRow(-1);

            const cell1 = row.insertCell(0);
            const cell2 = row.insertCell(1);
            const cell3 = row.insertCell(2);

            cell1.innerHTML = `<strong>Misi ${rowCount}</strong>`;
            cell2.innerHTML = `<input type="text" name="misi[]" class="form-control" placeholder="Tuliskan misi ke-${rowCount}">`;
            cell3.innerHTML = `<span class="remove-btn" onclick="removeRow(this)">&times;</span>`;
        }

        // Fungsi hapus baris
        function removeRow(el) {
            const row = el.closest("tr");
            row.remove();
            updateMisiLabels();
        }

        // Update penomoran "Misi 1, Misi 2, ..."
        function updateMisiLabels() {
            const table = document.getElementById("visiMisiTable").getElementsByTagName("tbody")[0];
            let counter = 1;
            for (let i = 0; i < table.rows.length; i++) {
                const firstCell = table.rows[i].cells[0];
                if (firstCell.innerText.includes("Misi")) {
                    firstCell.innerHTML = `<strong>Misi ${counter}</strong>`;
                    counter++;
                }
            }
        }

        //hamburger 
        const content = document.getElementById('content');
        toggleBtn.addEventListener('click', () => {
            content.classList.toggle('content-expanded');
        });
    </script>
    </script>
</body>

</html>