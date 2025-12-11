<?php
$pageTitle = "Dashboard Pengguna"; 

require_once "header.php";

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit(); 
}

$userName = htmlspecialchars($_SESSION["full_name"]); // Ambil nama pengguna

?>

    <h1>Selamat Datang, <?php echo $userName; ?>!</h1>
    <p>Ini adalah halaman utama Anda.</p>
    <a href="logout.php" class="btn btn-warning">Logout</a>

<?php require_once "footer.php"; ?>