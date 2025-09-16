<?php
// Jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari input form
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
    echo "<h2>Hasil Input:</h2>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>
            <tr>
                <th>No</th>
                <th>Nama Panggilan</th>
                <th>Nama Lengkap</th>
                <th>Umur</th>
            </tr>";
    foreach ($hasil as $index => $row) {
        echo "<tr>
                <td>".($index+1)."</td>
                <td>{$row['nama_panggilan']}</td>
                <td>{$row['nama_lengkap']}</td>
                <td>{$row['umur']}</td>
            </tr>";
    }
    echo "</table>";
} else {
    // Form input 10 orang
    ?>
    <form method="post">
        <h2>Input Data 10 Orang</h2>
        <table border="1" cellpadding="5" cellspacing="0">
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
        <br>
        <button type="submit">Simpan</button>
    </form>
    <?php
}
?>
