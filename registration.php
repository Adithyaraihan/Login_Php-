<?php
session_start();
if (isset($_SESSION["user"])) {
    header("Location: index.php");
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Registrasi Akun</h1>
        <?php
        if (isset($_POST["submit"])) {
            $fullName = $_POST["fullname"];
            $email = $_POST["email"];
            $password = $_POST["password"];
            $passwordRepeat = $_POST["repeat_password"];
            
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $errors = array();
            
            // Validasi Input
            if (empty($fullName) OR empty($email) OR empty($password) OR empty($passwordRepeat)) {
             array_push($errors,"Semua kolom wajib diisi.");
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
             array_push($errors, "Format Email tidak valid.");
            }
            if (strlen($password)<8) {
             array_push($errors,"Password minimal 8 karakter.");
            }
            if ($password!==$passwordRepeat) {
             array_push($errors,"Konfirmasi Password tidak cocok.");
            }
            
            require_once "database.php";
            
            $sql_check = "SELECT * FROM users WHERE email = ?";
            $stmt_check = mysqli_stmt_init($conn);
            if (mysqli_stmt_prepare($stmt_check, $sql_check)) {
                mysqli_stmt_bind_param($stmt_check, "s", $email);
                mysqli_stmt_execute($stmt_check);
                $result_check = mysqli_stmt_get_result($stmt_check);
                $rowCount = mysqli_num_rows($result_check);
                if ($rowCount > 0) {
                 array_push($errors,"Email sudah terdaftar!");
                }
            } else {
                die("Database error on email check.");
            }

            if (count($errors) > 0) {
             foreach ($errors as $error) {
                 echo "<div class='alert alert-danger'>$error</div>";
             }
            } else {
             $sql = "INSERT INTO users (full_name, email, password) VALUES ( ?, ?, ? )";
             $stmt = mysqli_stmt_init($conn);
             
             if (mysqli_stmt_prepare($stmt,$sql)) {
                 mysqli_stmt_bind_param($stmt,"sss",$fullName, $email, $passwordHash);
                 if (mysqli_stmt_execute($stmt)) {
                     echo "<div class='alert alert-success'>Anda berhasil terdaftar. Silakan <a href='login.php'>Login</a>.</div>";
                 } else {
                     die("Eksekusi INSERT gagal: " . mysqli_stmt_error($stmt));
                 }
                 
             } else {
                 die("SQL prepare error.");
             }
            }
        }
        ?>
        <form action="registration.php" method="post">
            <div class="form-group">
                <input type="text" class="form-control" name="fullname" placeholder="Full Name:" required value="<?php echo isset($fullName) ? htmlspecialchars($fullName) : ''; ?>">
            </div>
            <div class="form-group">
                <input type="email" class="form-control" name="email" placeholder="Email:" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="password" placeholder="Password:" required>
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="repeat_password" placeholder="Repeat Password:" required>
            </div>
            <div class="form-btn">
                <input type="submit" class="btn btn-primary" value="Register" name="submit">
            </div>
        </form>
        <div class="text-center mt-4">
            <p>Sudah terdaftar? <a href="login.php">Login di Sini</a></p>
        </div>
    </div>
</body>
</html>
<?php require_once "footer.php"; ?>
