<?php
$id=$_POST["id"];
$conn=mysqli_connect("127.0.0.1","root","","interscolaire");
$sql="SELECT * FROM eleve WHERE identifiant='$id';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0){
    die("Eleve déjà inscrit !");
}
$dt=date("Y-m-d") ;
$np=$_POST["np"];
$g=$_POST["genre"];
$niv=$_POST["niv"];
$sql= "INSERT INTO eleve VALUES('$id','$np','$g','$niv','N','$dt');";
$res=mysqli_query($conn,$sql);
if ($res) {
    echo "Candidat saisi";
}
else {
    echo mysqli_error($conn) ;
}