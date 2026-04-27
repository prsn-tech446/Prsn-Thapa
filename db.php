  <?php
    $host="localhost";
    $user="root";
    $pass="";
    $db="prsndb";
    $con = mysqli_connect("$host", "$user", "$pass", "$db");

    if(!$con) {
        die("connection fail: " .mysqli_connect_error());
    }
 ?>