<?php
$host="localhost";
$user="root";
$pass="";
$dbname="bookmyservice_db";

$conn=new mysqli($host,$user,$pass,$dbname);

if($conn->connect_error){
   
    die("Lidhja me databazen deshtoi: ".$conn->connect_error);

}
else{
    // echo"me sukses";
}
?>