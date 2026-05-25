<?php
session_start();
include 'koneksi.php';

date_default_timezone_set('Asia/Jakarta');
$tanggal = date("d-m-Y, H:i:s");

/* RESET */
if(isset($_POST['reset'])){
    session_destroy();
    header("Location: index.php");
    exit;
}

/* HITUNG */
if(isset($_POST['hitung'])){

    $id = $_POST['barang'];
    $jumlah = $_POST['jumlah'];
    $bayar = $_POST['bayar'];
    $pembeli = $_POST['pembeli'];
    $metode = $_POST['metode'];

    $q = mysqli_query($conn,"SELECT * FROM barang WHERE id='$id'");
    $b = mysqli_fetch_assoc($q);

    if($b){

        $_SESSION['pembeli'] = htmlspecialchars($pembeli);
        $_SESSION['nama'] = $b['nama_barang'];
        $_SESSION['harga'] = $b['harga'];
        $_SESSION['gambar'] = $b['gambar'];
        $_SESSION['jumlah'] = $jumlah;

        $_SESSION['total'] = $b['harga'] * $jumlah;
        $_SESSION['kembalian'] = $bayar - $_SESSION['total'];
        $_SESSION['metode'] = $metode;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Jensen POS System</title>

<style>

body{
    font-family: Arial;
    background:#eef2f7;
    margin:0;
}

/* HEADER */
.header{
    background:green;
    color:white;
    padding:15px;
    text-align:center;
    font-weight:bold;
}

/* CONTAINER */
.container{
    width:95%;
    max-width:1100px;
    margin:auto;
    padding:20px;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(170px,1fr));
    gap:15px;
}

/* CARD */
.card{
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

.card img{
    width:100%;
    height:130px;
    object-fit:cover;
}

.card-body{
    padding:10px;
}

.price{
    color:green;
    font-weight:bold;
}

/* BOX */
.box{
    margin-top:20px;
    background:white;
    padding:18px;
    border-radius:12px;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

/* INPUT */
input,select{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:1px solid #ddd;
    border-radius:8px;
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    margin-top:10px;
    cursor:pointer;
    font-weight:bold;
}

.btn-hitung{background:green;color:white;}
.btn-reset{background:red;color:white;}
.btn-print{background:blue;color:white;}

/* STRUK */
.struk{
    display:flex;
    gap:15px;
    align-items:center;
}

.struk img{
    width:85px;
    height:85px;
    object-fit:cover;
    border-radius:10px;
}

.total{color:green;font-weight:bold;}
.kembalian{color:blue;font-weight:bold;}

/* PRINT */
@media print{
    .grid, input, select, button, .header{
        display:none;
    }
    .box{
        box-shadow:none;
    }
}

</style>

</head>
<body>

<div class="header">
    JENSEN MINI MARKET POS
</div>

<div class="container">

<!-- PRODUK -->
<div class="grid">

<?php
$data = mysqli_query($conn,"SELECT * FROM barang");
while($d = mysqli_fetch_assoc($data)){
?>
<div class="card">
    <img src="./gambar/<?php echo $d['gambar']; ?>">
    <div class="card-body">
        <h4><?php echo $d['nama_barang']; ?></h4>
        <div class="price">Rp <?php echo number_format($d['harga']); ?></div>
    </div>
</div>
<?php } ?>

</div>

<!-- KASIR -->
<div class="box">

<form method="POST">

<input type="text" name="pembeli" placeholder="Nama Pembeli" required>

<select name="barang" required>
<?php
$data = mysqli_query($conn,"SELECT * FROM barang");
while($d = mysqli_fetch_assoc($data)){
?>
<option value="<?php echo $d['id']; ?>">
<?php echo $d['nama_barang']; ?>
</option>
<?php } ?>
</select>

<input type="number" name="jumlah" placeholder="Jumlah" required>
<input type="number" name="bayar" placeholder="Uang Bayar (Cash)" required>

<!-- METODE PEMBAYARAN -->
<select name="metode" required>
    <option value="">-- Pilih Metode Pembayaran --</option>
    <option value="Cash">Cash</option>
    <option value="DANA">DANA</option>
    <option value="OVO">OVO</option>
    <option value="GoPay">GoPay</option>
    <option value="BCA">BCA</option>
    <option value="BNI">BNI</option>
    <option value="BRImo">BRImo</option>
    <option value="SeaBank">SeaBank</option>
</select>

<button class="btn-hitung" name="hitung">Hitung</button>
<button class="btn-reset" name="reset">Reset</button>

</form>

<?php if(isset($_SESSION['total'])){ ?>

<div class="box struk">

    <img src="./gambar/<?php echo $_SESSION['gambar']; ?>">

    <div>

        <h4><?php echo $_SESSION['nama']; ?></h4>

        <p><b>Pembeli:</b> <?php echo $_SESSION['pembeli']; ?></p>
        <p><b>Pembayaran:</b> <?php echo $_SESSION['metode']; ?></p>
        <p>Tanggal: <?php echo $tanggal; ?></p>

        <div class="total">
            Total: Rp <?php echo number_format($_SESSION['total']); ?>
        </div>

        <div class="kembalian">
            Kembalian: Rp <?php echo number_format($_SESSION['kembalian']); ?>
        </div>

        <button class="btn-print" onclick="window.print()">
            Cetak Struk
        </button>

    </div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>