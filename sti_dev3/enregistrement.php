<?php
$f=$_POST["fr"];
$cin=$_POST["cin"];
$conn=mysqli_connect("127.0.0.1","root","","ges_col");
$sql="SELECT * FROM expediteur WHERE cinExp='$cin';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)==0) {
    die("Expediteur inexistant");
}

$dt=date("Y-m-d h:i:s");
$np=$_POST["np"];
$adr=$_POST["adr"];
$code=intval($_POST["code"]);
$tran=$_POST["tr"];
$sql="INSERT INTO colis(dateColis,nomDest,adrDest,codePostal,fragile,cinExp,idTrans) VALUES('$dt','$np','$adr',$code,'$f','$cin','$tran');";
$res=mysqli_query($conn,$sql);
if ($res) {
    echo  "Enregistrement réalisé avec succès";
}
