<?php
$num=$_POST["num"];
$nom=$_POST[""];
$prenom=$_POST[""];
$g=$_POST["g"];
$conn=mysqli_connect("127.0.0.1","root","","eval_voit");
$sql="SELECT * FROM testeur WHERE numPermis='$num'; ";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0) {
    die("Numéro de permis déjà existant");
}
$sql="INSERT INTO testeur VALUES('$num','$nom','$prenom','$g');";
$res=mysqli_query($conn,$sql);
if ($res) {
    echo "Enregistrement fait avec succès";
}