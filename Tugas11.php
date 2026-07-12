<?php
session_start();

/* DATA AWAL */
if(!isset($_SESSION['mahasiswa'])){

    $_SESSION['mahasiswa'] = [

        [
            "nim" => "13012012",
            "nama" => "James Situmorang",
            "tempat_lahir" => "Medan",
            "tanggal_lahir" => "1995-04-02",
            "fakultas" => "Kedokteran",
            "jurusan" => "Kedokteran Gigi",
            "ipk" => "2.70"
        ],

        [
            "nim" => "14005011",
            "nama" => "Riana Putria",
            "tempat_lahir" => "Padang",
            "tanggal_lahir" => "1996-11-23",
            "fakultas" => "FMIPA",
            "jurusan" => "Kimia",
            "ipk" => "3.10"
        ],

        [
            "nim" => "15002032",
            "nama" => "Rina Kumala Sari",
            "tempat_lahir" => "Jakarta",
            "tanggal_lahir" => "1997-06-28",
            "fakultas" => "Ekonomi",
            "jurusan" => "Akuntansi",
            "ipk" => "3.40"
        ],

        [
            "nim" => "15021044",
            "nama" => "Rudi Permana",
            "tempat_lahir" => "Bandung",
            "tanggal_lahir" => "1994-08-22",
            "fakultas" => "FASILKOM",
            "jurusan" => "Ilmu Komputer",
            "ipk" => "2.90"
        ],

        [
            "nim" => "15003036",
            "nama" => "Sari Citra Lestari",
            "tempat_lahir" => "Jakarta",
            "tanggal_lahir" => "1997-12-31",
            "fakultas" => "Ekonomi",
            "jurusan" => "Manajemen",
            "ipk" => "3.50"
        ]

    ];
}

/* HAPUS DATA */
if(isset($_GET['hapus'])){

    $index = $_GET['hapus'];

    unset($_SESSION['mahasiswa'][$index]);

    $_SESSION['mahasiswa'] = array_values($_SESSION['mahasiswa']);

    header("Location: Tugas11.php");
    exit();
}

$mahasiswa = $_SESSION['mahasiswa'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Daftar Mahasiswa</title>

<style>

body{
    font-family: Arial;
    margin:20px;
}

table{
    border-collapse: collapse;
    width:100%;
}

th, td{
    border:1px solid black;
    padding:10px;
    text-align:center;
}

th{
    background-color:#f2f2f2;
}

.abu{
    background-color:#d9d9d9;
}

.edit{
    background-color:lightblue;
    padding:5px 10px;
    text-decoration:none;
    color:black;
}

.hapus{
    background-color:lightcoral;
    padding:5px 10px;
    text-decoration:none;
    color:black;
}

.tambah{
    padding:8px 12px;
    margin-bottom:15px;
}

</style>

</head>

<body>

<h2>Daftar Mahasiswa</h2>

<a href="TambahData.php">
    <button type="button" class="tambah">
        + Tambah Data
    </button>
</a>

<table>

<tr>
    <th>NIM</th>
    <th>Nama</th>
    <th>Tempat Lahir</th>
    <th>Tanggal Lahir</th>
    <th>Fakultas</th>
    <th>Jurusan</th>
    <th>IPK</th>
    <th>Aksi</th>
</tr>

<?php
foreach($mahasiswa as $index => $mhs){

    $warna = "";

    if($mhs['nama'] == "Riana Putria"){
        $warna = "abu";
    }
?>
<tr class="<?php echo $warna; ?>">

    <td><?php echo $mhs['nim']; ?></td>
    <td><?php echo $mhs['nama']; ?></td>
    <td><?php echo $mhs['tempat_lahir']; ?></td>
    <td><?php echo $mhs['tanggal_lahir']; ?></td>
    <td><?php echo $mhs['fakultas']; ?></td>
    <td><?php echo $mhs['jurusan']; ?></td>
    <td><?php echo $mhs['ipk']; ?></td>

    <td>

        <a class="edit"
           href="EditData.php?index=<?php echo $index; ?>">
            Edit
        </a>

        <a class="hapus"
           href="Tugas11.php?hapus=<?php echo $index; ?>"
           onclick="return confirm('Yakin ingin menghapus data ini?')">
            Hapus
        </a>

    </td>

</tr>

<?php
}
?>

</table>

</body>
</html>