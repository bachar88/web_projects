<?php
$conn=mysqli_connect("127.0.0.1","root","","sti");
$id=$_POST["id"];
$sql="select * from notes where id='$id';";
$res=mysqli_query($conn,$sql);
$nbr=mysqli_num_rows($res);
if ($nbr!=0) {
    die("L'identifiant est déjà utilisé");
}
$np=$_POST["nom"];
$genre=$_POST["genre"];
$sql="select * from notes where nom_prenom='$np'; ";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0) {
    die("Le nom et le prenom sont déjà utilisés");
}
$sql="insert into notes (id,nom_prenom,genre) values ('$id','$np','$genre');";
$res=mysqli_query($conn,$sql);
if ($res) {
    echo "Insertion effectuée avec succès";
}
else{
    die("Erreur : ".mysqli_error($conn));
}

