<?php
$num=$_POST["num"];
$type=$_POST["type"];
$cin=$_POST["cin"];
$sol=$_POST["sol"];
$conn=mysqli_connect("127.0.0.1","root","","BD<243260>");
$sql="SELECT * FROM compte WHERE numero='$num';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0) {
    die("Erreur : compte existant");
}
$sql="INSERT INTO compte VALUES('$num','$cin','$type',$sol); ";
$res=mysqli_query($conn,$sql);
if ($res) {
    echo "Ajout d’un nouveau compte effectué avec succès";
}