<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BABAYOTHRIF</title>
    <link rel="stylesheet" href="css/desainlogin1.css">
</head>
<body id="bg-login">
    <div class="box-login">
        <h4>BABAYOTHRIF</h2>
        <h2>Login</h2>
        <form action="" method="POST">
            <input type="text" name="user" placeholder="Username" class="input-control">
            <input type="password" name="pass" placeholder="Password" class="input-control">
            <input type="submit" name="submit" value="Login" class="btn">
            <p>Belum Punya Akun? <a href="regis.php">Daftar Disini</a></p>
        </form>
        <?php 
        
            if(isset($_POST['submit'])){
                include 'connect.php';
                session_start();
                $user = $_POST['user'];
                $pass = $_POST['pass'];

                $cek = mysqli_query($connect, "SELECT * FROM admin WHERE username = '".$user."' AND password = '".$pass."'");
                if(mysqli_num_rows($cek) > 0){
                    $d = mysqli_fetch_object($cek);
                    $_SESSION['status_login']= true;
                    $_SESSION['admin_global'] =$d;
                    $_SESSION['id'] = $d->id_admin;
                    echo '<script>window.location="homelogin.php"</script>';
                }else{
                    echo '<script>alert("Username/Password Anda Salah!")</script>';
                }
            }
        ?>
    </div>
</body>
</html>