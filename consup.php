<?php
$hostname = "localhost";
$username = "root";
$password = '';
$dbname = "supplier";

try {
    $scon = mysqli_connect($hostname, $username, $password, $dbname);
} catch (mysqli_sql_exception $e) {
    die($e->getMessage());
}

?>



