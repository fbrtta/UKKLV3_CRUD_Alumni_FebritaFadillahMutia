<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h4>APLIKASI DATA ALUMNI</h4>
    <h2>DATA ALUMNI SMK TELKOM LAMPUNG</h2>
    <h5>Pencarian Data</h5>
   <a href="tambah_alumni.php"> Tambah Data</a>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Tahun Lulus</th>
            <th>Jurusan</th>
            <th>Pekerjaan Saat Ini</th>
            <th>Nomor Telepon</th>
            <th>Email</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM alumni");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
        <td>{$row['Id_Alumni']}</td>
        <td>{$row['Nama_Lengkap']}</td>
        <td>{$row['Tahun_Lulus']}</td>
        <td>{$row['Jurusan']}</td>
        <td>{$row['Pekerjaan_Saat_Ini']}</td>
        <td>{$row['Nomor_Telepon']}</td>
        <td>{$row['Email']}</td>
        <td>{$row['Alamat']}</td>
        <td>
          <a href='edit.php?id={$row['Id_Alumni']}'>📝</a> |
          <a href='hapus.php?id={$row['Id_Alumni']}' onclick=\"return confirm('Yakin ingin hapus?')\">🗑️</a>
        </td>
      </tr>";
        }
        ?>
    </table>
</body>

</html>