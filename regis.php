<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | BABAYOTHRIF</title>
    <link rel="stylesheet" href="css/desainlogin1.css">
</head>
<body id="bg-login">
    <div class="box-login">
        <h4>BABAYOTHRIF</h2>
        <h2>Daftar</h2>
        <form action="" method="POST">
            <input type="text" name="nama" placeholder="Nama" class="input-control">
            <input type="text" name="user" placeholder="Username" class="input-control">
            <input type="password" name="pass" placeholder="Password" class="input-control">
            <input type="submit" name="submit" value="Daftar" class="btn">
            <p>Sudah Punya Akun? <a href="login.php">Login Disini</a></p>
        </form>
        <?php 
        if(isset($_POST['submit'])){
        include 'connect.php';
                $nama = $_POST['nama'];
                $user = $_POST['user'];
                $pass = $_POST['pass'];

                $simpan = mysqli_query($connect, "INSERT INTO admin values ('','$nama','$user','$pass')");

                if(empty($simpan)){
                    echo '<script>alert("Registrasi gagal")</script>';
                }else{
                    echo '<script>alert("Registrasi Berhasil")</script>';
                    echo '<script>window.location="login.php"</script>';
                }
                }
            
        ?>
    </div>
</body>
</html>