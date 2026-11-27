<?php
$hostname = "www.rtnts.com";
$username = "rtntsco1_rtntssupplier";
$password = 'R[gbf=XO6Y%0)Fr4';
$dbname = "rtntsco1_rtntssupplier";

try {
    $scon = mysqli_connect($hostname, $username, $password, $dbname);
} catch (mysqli_sql_exception $e) {
    die($e->getMessage());
}

?>



