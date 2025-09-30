<?php
// Jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $namaPanggilan = $_POST['nama_panggilan'];
    $namaLengkap   = $_POST['nama_lengkap'];
    $umur          = $_POST['umur'];

    // Gabungkan menjadi satu array
    $data = [];
    for ($i = 0; $i < count($namaPanggilan); $i++) {
        $data[] = [$namaPanggilan[$i], $namaLengkap[$i], $umur[$i]];
    }

    // Gunakan array_map untuk memformat
    $hasil = array_map(function($item) {
        return [
            "nama_panggilan" => $item[0],
            "nama_lengkap"   => $item[1],
            "umur"           => $item[2] . " tahun"
        ];
    }, $data);

    // Tampilkan hasil
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Hasil Input</title>
        <style>
            body {
                font-family: 'Segoe UI', sans-serif;
                background: #f0f2f5;
                padding: 20px;
            }
            h2 {
                text-align: center;
                color: #333;
            }
            table {
                width: 80%;
                margin: 20px auto;
                border-collapse: collapse;
                background: #fff;
                box-shadow: 0 4px 10px rgba(0,0,0,0.1);
                border-radius: 10px;
                overflow: hidden;
            }
            th, td {
                padding: 12px 15px;
                text-align: center;
            }
            th {
                background: #4CAF50;
                color: white;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            tr:nth-child(even) {
                background: #f9f9f9;
            }
            tr:hover {
                background: #eaf5ea;
            }
            td {
                color: #333;
            }
            .btn-back {
                display: block;
                margin: 20px auto;
                padding: 10px 20px;
                background: #4CAF50;
                color: #fff;
                border: none;
                border-radius: 5px;
                font-size: 16px;
                cursor: pointer;
                text-decoration: none;
                transition: background 0.3s ease;
            }
            .btn-back:hover {
                background: #45a049;
            }
        </style>
    </head>
    <body>
        <h2>Hasil Input Data</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Nama Panggilan</th>
                <th>Nama Lengkap</th>
                <th>Umur</th>
            </tr>
            <?php foreach ($hasil as $index => $row) { ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($row['nama_panggilan']) ?></td>
                    <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                    <td><?= htmlspecialchars($row['umur']) ?></td>
                </tr>
            <?php } ?>
        </table>
        <a href="" class="btn-back">Kembali</a>
    </body>
    </html>
    <?php
} else {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Form Input</title>
        <style>
            body {
                font-family: 'Segoe UI', sans-serif;
                background: #f0f2f5;
                padding: 20px;
            }
            h2 {
                text-align: center;
                color: #333;
            }
            form {
                width: 90%;
                max-width: 900px;
                margin: auto;
                background: #fff;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 15px;
            }
            th, td {
                border: 1px solid #ddd;
                padding: 10px;
                text-align: center;
            }
            th {
                background: #4CAF50;
                color: white;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            input[type="text"], input[type="number"] {
                width: 90%;
                padding: 8px;
                border: 1px solid #ccc;
                border-radius: 5px;
                outline: none;
                transition: border 0.3s;
            }
            input[type="text"]:focus, input[type="number"]:focus {
                border: 1px solid #4CAF50;
            }
            button {
                display: block;
                margin: 20px auto;
                padding: 12px 25px;
                font-size: 16px;
                border: none;
                border-radius: 5px;
                background: #4CAF50;
                color: white;
                cursor: pointer;
                transition: background 0.3s;
            }
            button:hover {
                background: #45a049;
            }
        </style>
    </head>
    <body>
        <form method="post">
            <h2>Input Data 10 Orang</h2>
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Panggilan</th>
                    <th>Nama Lengkap</th>
                    <th>Umur</th>
                </tr>
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <tr>
                        <td><?= $i ?></td>
                        <td><input type="text" name="nama_panggilan[]" required></td>
                        <td><input type="text" name="nama_lengkap[]" required></td>
                        <td><input type="number" name="umur[]" required></td>
                    </tr>
                <?php } ?>
            </table>
            <button type="submit">Simpan</button>
        </form>
    </body>
    </html>
    <?php
}
?>
