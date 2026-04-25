<?php
$cin=$_POST["cin"];
$gsm=$_POST["gsm"];
$email=$_POST["email"];
$conn=mysqli_connect("127.0.0.1","root","","ehaouia");
$id1=substr($gsm,0,2);
$id2=substr($cin,4,4);
$p=strpos($email,"@");
$id3=substr($email,$p-2,2);
$id=$id1.$id2.$id3;
$sql="select * from mobile_id where cin='$cin' or gsm='$gsm' or email='$email';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)) {
    die("Donées existent déjà");
}
$date=date("Y-m-d H:i:s");
$sql="insert into mobile_id(cin,gsm,email,mobile_id,date_insc) values ('$cin','$gsm','$email','$id','$date');";
$res=mysqli_query($conn,$sql);
    echo "<h1>Vous etes inscrit</h1>";
    echo "<h3>CIN</h3> $cin";
    echo "<h3>GSM</h3> $gsm";
    echo "<h3>Email</h3> $email";
    echo "<h3>Votre mobile ID est</h3> $id";
    echo "<h3>Date d'inscription</h3> $date";
