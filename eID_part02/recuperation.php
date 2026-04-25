<?php
$cin=$_POST["cin"];
$gsm=$_POST["gsm"];
$conn=mysqli_connect("127.0.0.1","root","","ehaouia");
$sql="select * from mobile_id where cin='$cin' and gsm='$gsm';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)==0) {
    die("Données n'existe pas");
}
