<?php
    $host="localhost";
    $user="root";
    $pass="";
    $database="babayo";

    $connect=mysqli_connect($host,$user,$pass);

    if ($connect){
        $opendb=mysqli_select_db($connect,$database);  
    }else{
        echo "Database Gagal Terhubung" ;
    }
?>