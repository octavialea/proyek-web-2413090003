<?php
session_start();

if(!isset($_GET['index'])){
    header("Location: Tugas11.php");
    exit();
}

$index = $_GET['index'];

$data = $_SESSION['mahasiswa'][$index];

if(isset($_POST['update'])){

    $_SESSION['mahasiswa'][$index] = [

        "nim" => $_POST['nim'],
        "nama" => $_POST['nama'],
        "tempat_lahir" => $_POST['tempat_lahir'],
        "tanggal_lahir" => $_POST['tanggal_lahir'],
        "fakultas" => $_POST['fakultas'],
        "jurusan" => $_POST['jurusan'],
        "ipk" => $_POST['ipk']

    ];

    header("Location: Tugas11.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mahasiswa</title>
</head>
<body>

<h2>Edit Data Mahasiswa</h2>

<form method="POST">

<p>NIM</p>
<input type="text" name="nim"
value="<?php echo $data['nim']; ?>">

<p>Nama</p>
<input type="text" name="nama"
value="<?php echo $data['nama']; ?>">

<p>Tempat Lahir</p>
<input type="text" name="tempat_lahir"
value="<?php echo $data['tempat_lahir']; ?>">

<p>Tanggal Lahir</p>
<input type="date" name="tanggal_lahir"
value="<?php echo $data['tanggal_lahir']; ?>">

<p>Fakultas</p>
<input type="text" name="fakultas"
value="<?php echo $data['fakultas']; ?>">

<p>Jurusan</p>
<input type="text" name="jurusan"
value="<?php echo $data['jurusan']; ?>">

<p>IPK</p>
<input type="text" name="ipk"
value="<?php echo $data['ipk']; ?>">

<br><br>

<button type="submit" name="update">
    Update
</button>

<a href="Tugas11.php">
    <button type="button">
        Kembali
    </button>
</a>

</form>

</body>
</html>