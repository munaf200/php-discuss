<?php

$host = "localhost";
$username = "root";
$pass = null;

try{
$conn = new PDO("mysql:host=$host;dbname=discuss",$username,$pass);
$conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e){
    echo $e->getMessage();

}
// $conn = new mysqli($host,$username,$pass,'discuss');
// if($conn)
//     {
//         echo "succes";
//     }
//     else{
//         echo "failded";

//     }
// if($res)
//     {
//         echo "succes";
//     }
//     else{
//         echo "failded";

//     }