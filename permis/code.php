<?php
$type=$_POST["type"];
if ($type=="Autre") {
    $type=$_POST["prc"];
}
$mat=$_POST["mat"];
$date=$_POST["dt"];
$np=$_POST["np"];
$mail=$_POST["email"];
$conn=mysqli_connect("127.0.0.1","root","","conduite");
$sql="SELECT * FROM Candidat WHERE matricule='$mat';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)==0) {
    echo "Bienvenue, c'est votre première inscription";
    $sql="INSERT INTO candidat VALUES('$mat','$np','$mail');";
    $res=mysqli_query($conn,$sql);
}
else {
    $sql="UPDATE Candidat SET nomprenom='$np', email='$mail' WHERE matricule='$mat'; ";
    $res=mysqli_query($conn,$sql);
}
$sql="SELECT * FROM inscricode WHERE matricule='$mat';";
$res=mysqli_query($conn,$sql);
$sql1="SELECT * FROM inscricode WHERE matricule='$mat' ORDER BY date_inscri DESC LIMIT 1;";
$res1=mysqli_query($conn,$sql1);
if (mysqli_num_rows($res)!=0)  {
    $tab=mysqli_fetch_array($res1);
    $dt=$tab["date_inscri"];
    $ty=$tab["type_permis"];
}
if (mysqli_num_rows($res)==0) {
    echo "Bonne chance ! ";
}
elseif($dt==$date && $type==$ty){
    die("Vous êtes déjà inscrit!");
}
else {
    echo "La dernière fois vous vous êtes inscrit au code pour un permis type'$type' le '$date'";
}
$sql="INSERT INTO inscricode VALUES('$mat','$type','$date'); ";
$res=mysqli_query($conn,$sql);
if ($res) {
    echo "Votre inscription est confirmée!";
}