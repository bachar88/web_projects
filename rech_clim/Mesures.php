<?php
$id=intval($_POST["id"]);
$saison=$_POST["saison"];
$ann=intval($_POST["ann"]);
$temp=floatval($_POST["temp"]);
$pluie=intval($_POST["pluie"]);
$conn=mysqli_connect("127.0.0.1","root","","rech_clim");
$sql="SELECT * FROM Mesure WHERE idStation=$id and saison='$saison' and annee=$ann; ";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0) {
    die("Mesures déjà enregistrées !");
}
$sql="INSERT INTO Mesure VALUES($id,$ann,'$saison',$temp,$pluie);";
$res=mysqli_query($conn,$sql);
if ($res) {
    echo "Ajout effectué avec succès";
}