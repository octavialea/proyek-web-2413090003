<?php
session_start();

if(isset($_POST['simpan'])){

    $dataBaru = array(
        "nim" => $_POST['nim'],
        "nama" => $_POST['nama'],
        "tempat_lahir" => $_POST['tempat_lahir'],
        "tanggal_lahir" => $_POST['tanggal_lahir'],
        "fakultas" => $_POST['fakultas'],
        "jurusan" => $_POST['jurusan'],
        "ipk" => $_POST['ipk']
    );

    $_SESSION['mahasiswa'][] = $dataBaru;

    header("Location: Tugas11.php");
    exit();
}
?>

<!DOCTYPE html>

<html>
<head>
    <title>Tambah Data Mahasiswa</title>

```
<style>

    body{
        font-family: Arial, sans-serif;
        margin: 20px;
    }

    h2{
        margin-bottom: 20px;
    }

    table{
        width: 60%;
        border-collapse: collapse;
    }

    td{
        padding: 10px;
    }

    input{
        width: 100%;
        padding: 8px;
    }

    .btn{
        padding: 8px 15px;
        cursor: pointer;
    }

</style>
```

</head>

<body>

<h2>Form Tambah Data Mahasiswa</h2>

<form method="POST" action="">

<table>

<tr>
    <td>NIM</td>
    <td>
        <input type="text" name="nim" required>
    </td>
</tr>

<tr>
    <td>Nama</td>
    <td>
        <input type="text" name="nama" required>
    </td>
</tr>

<tr>
    <td>Tempat Lahir</td>
    <td>
        <input type="text" name="tempat_lahir" required>
    </td>
</tr>

<tr>
    <td>Tanggal Lahir</td>
    <td>
        <input type="date" name="tanggal_lahir" required>
    </td>
</tr>

<tr>
    <td>Fakultas</td>
    <td>
        <input type="text" name="fakultas" required>
    </td>
</tr>

<tr>
    <td>Jurusan</td>
    <td>
        <input type="text" name="jurusan" required>
    </td>
</tr>

<tr>
    <td>IPK</td>
    <td>
        <input type="text" name="ipk" required>
    </td>
</tr>

<tr>
    <td colspan="2">

```
    <button type="submit" name="simpan" class="btn">
        Simpan
    </button>

    <a href="Tugas11.php">
        <button type="button" class="btn">
            Kembali
        </button>
    </a>

</td>
```

</tr>

</table>

</form>

</body>
</html>
