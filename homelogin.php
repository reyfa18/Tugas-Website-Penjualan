<?php
    session_start();
    if($_SESSION['status_login'] != true){
        echo '<script>window.location="login.php"</script>';
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME | BABAYOTHRIF</title>
    <link rel="stylesheet" href="./css/desain.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
<body>

    </div>
    <header>
        <div class="container">
            <h1><a href="home.php">BABAYOTHRIF</a></h1>
            <ul>
                <li class="active"><a href="homelogin.php">HOME</a></li>
                <li><a href="cataloglogin.php">CATALOG</a></li>
                <li><a href="contactlogin.php">CONTACS</a></li>
                <li>|</li>
                <li><a href="login.php"><i class="fa-solid fa-right-from-bracket"></i></a></li>
            </ul>
        </div>
    </header>
    <!-- banner -->
    <section class="banner">
        <h2>Welcome to BABAYOTHRIF Store</h2>
        </section>
        
        <!-- catalog -->
        <section class="cataloghome">
            <h3>CATALOG</h3> 
            <h4 align="center"><a href="catalog.php">Go To Catalog Product</a></h4>

        <section class="about">
            <div class="tentang">
                <h3>ABOUT</h3>
                <p align="center">Usaha pakaian remaja merupakan bisnis yang memiliki prospek cerah. 
                    Hal ini didasarkan pada semakin berkembang nya dan tinggi nya kebutuhan masyarakat terutama remaja terhadap pelayanan yang berhubungan dengan kebutuhan fashion
                     maka kami mengeluarkan produk kaos polos berbahan 30s cotton combed dengan variasi banyak warna sertaa bahan yang nyaman</p>
                <p align="center">-BABAYOTHRIF</p>
            </div>

        </section>
</section>
    <section class="footer">
        <p align="center">Copyright &copy; 2022 BABAYOTHRIF </p>
    </section>
</body>
</html>