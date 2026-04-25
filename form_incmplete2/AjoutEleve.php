<?php
$id=$_POST["id"];
$np=$_POST["np"];
$genre=$_POST["genre"];
$dc1=doubleval($_POST["DC1"]);
$dc2=doubleval($_POST["DC2"]);
$ds=doubleval($_POST["DS"]);
$conn=mysqli_connect("127.0.0.1","root","","sti");
$sql="select * from notes where id='$id';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0) {
    die("L'identifiant inséré existe déjà :(");
}
$sql="select * from notes where nom_prenom='$np';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0) {
    die("Le nom_prenom inséré existe déjà :(");
}
$sql="insert into notes(id,nom_prenom,genre,dc1,dc2,ds) values ('$id','$np','$genre',$dc1,$dc2,$ds);";
$res=mysqli_query($conn,$sql);
if ($res) {
    echo "Les données sont insérées avec succès";
}
else{
    echo "Erreur : ".mysqli_error($conn);
}
echo "<div>";
echo "<a href='ListeEleves.php'>Annuler</a>";
echo"</div>";
?>