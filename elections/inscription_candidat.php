<?php
$id=$_POST["id"];
$niv=$_POST["niv"];
$conn=mysqli_connect("127.0.0.1","root","","interscolaire");
$sql="SELECT * FROM eleve WHERE identifiant='$id' AND niveau='$niv';";
$res=mysqli_query($conn,$sql);
if(mysqli_num_rows($res)==0){
    die("Informations incorrecte !");
}
$tab=mysqli_fetch_array($res);
$c=$tab["Candidat"];
if($c== "O"){
    die("Vous êtes déjà un candidat !");
}
$sql= "SELECT COUNT(*) FROM eleve WHERE niveau='$niv';";
$res=mysqli_query($conn,$sql);
if(mysqli_num_rows($res)>= 5){
    die("Trop tard, uniquement 5 candidats par niveau !");
}
$sql= "UPDATE eleve SET Candidat='O';";
$res=mysqli_query($conn,$sql);
echo"Mise à jour confirmée";