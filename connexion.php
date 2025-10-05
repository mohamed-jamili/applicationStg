<?php

$dsn = "mysql:host=localhost;dbname=gestion_stagiaire";
$username = "root";
$password = "";

try {

    $pdo = new PDO($dsn,$username,$password);
    echo "";

} catch (PDOException $e) {

    echo "failed ". $e->getMessage();

}




?>