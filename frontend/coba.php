<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Diagram Perbandingan Jenis Kelamin</title>
</head>
<body>

    <!-- <h2>Diagram Perbandingan Jenis Kelamin</h2> -->
    <div style="width: 50%; margin: auto;">
        <canvas id="genderChart"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    // Mengambil data dari skrip PHP
    fetch('../backend/get_gender.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Jaringan tidak merespons dengan baik');
            }
            return response.json();
        })
        .then(data => {
            const ctx = document.getElementById('genderChart').getContext('2d');
            const totalPenduduk = data.jumlah.reduce((a, b) => a + b, 0);

            // Membuat diagram pie dengan Chart.js
            new Chart(ctx, {
                type: 'pie',
                data: {
                    // labels: data.labels,
                    datasets: [{
                        // label: 'Jumlah Penduduk',
                        data: data.jumlah,
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.6)', // Warna untuk Laki-laki
                            'rgba(255, 99, 132, 0.6)'  // Warna untuk Perempuan
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 99, 132, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: `Total Penduduk: ${totalPenduduk}`
                        }
                    }
                }
            });
        })
        .catch(error => console.error('Ada masalah dengan pengambilan data:', error));
    </script>

</body>
</html>