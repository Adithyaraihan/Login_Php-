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
    <title>Login Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Login Akun</h1>
        <?php
        if (isset($_POST["login"])) {
            $email = $_POST["email"];
            $password = $_POST["password"];
            
            if (empty($email) OR empty($password)) {
                 echo "<div class='alert alert-danger'>Email dan Password wajib diisi.</div>";
                 goto end_php; 
            }
            
            require_once "database.php";
            
            $sql = "SELECT * FROM users WHERE email = ?";
            $stmt = mysqli_stmt_init($conn);
            
            if (mysqli_stmt_prepare($stmt, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $email);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $user = mysqli_fetch_array($result, MYSQLI_ASSOC);
                
                if ($user) {
                    if (password_verify($password, $user["password"])) {
                        $_SESSION["user"] = "yes";
                        $_SESSION["full_name"] = $user["full_name"];
                        
                        header("Location: index.php");
                        exit();
                    } else {
                        echo "<div class='alert alert-danger'>Password tidak cocok.</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger'>Email tidak ditemukan.</div>";
                }
            } else {
                 die("Database error during preparation.");
            }
        }
        end_php:
        ?>
        <form action="login.php" method="post">
            <div class="form-group">
                <input type="email" placeholder="Enter Email:" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <input type="password" placeholder="Enter Password:" name="password" class="form-control" required>
            </div>
            <div class="form-btn">
                <input type="submit" value="Login" name="login" class="btn btn-primary">
            </div>
        </form>
        <div class="text-center mt-4">
            <p>Belum terdaftar? <a href="registration.php">Daftar di Sini</a></p>
        </div>
    </div>
</body>
</html>

<?php require_once "footer.php"; ?>
