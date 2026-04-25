<?php
$cat=intval($_POST["cat"]);
$desc=$_POST["desc"];
$taille=$_POST["taille"];
$prix=intval($_POST["prix"]);
$conn=mysqli_connect("127.0.0.1","root","","BD_TP10");
 $sql="INSERT INTO habit(description,taille,prix,codeCat) VALUES ('$desc','$taille',prix,codeCat);";
$res=mysqli_query($conn,$sql);
echo "Enregistrement réalisé avec succès"; 