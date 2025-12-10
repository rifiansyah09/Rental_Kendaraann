<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container mt-3">
    <h3 class="mb-3"></h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Alamat</th>
                <th>Status Pinjam</th>
                <th>Nama Kendaraan</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $query = "SELECT p.*, u.user_nama, u.user_alamat, k.kendaraan_nama 
                  FROM pinjam p 
                  JOIN user u ON p.user_id = u.user_id 
                  JOIN kendaraan k ON p.kendaraan_nomor = k.kendaraan_nomor";

        $result = mysqli_query($koneksi, $query);
        $no = 1;

        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$no}</td>
                    <td>{$row['user_nama']}</td>
                    <td>{$row['user_alamat']}</td>
                    <td>{$row['pinjam_status']}</td>
                    <td>{$row['kendaraan_nama']}</td>
                    <td>{$row['tgl_pinjam']}</td>
                    <td>{$row['tgl_kembali']}</td>
                  </tr>";
            $no++;
        }
        ?>
        </tbody>
    </table>
</div>
    <?php
    include'../footer.php';
?>

</body>
</html>