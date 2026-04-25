<?php
$conn=mysqli_connect("127.0.0.1","root","","sti");
$id=$_POST["id"];
$dc1=doubleval($_POST["DC1"]);
$dc2=doubleval($_POST["DC2"]);
$ds=doubleval($_POST["DS"]);
$genre=$_POST["genre"];
$np=$_POST["np"];
$sql="select * from notes where id='$id';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)==0) {
    die("Identifiant n'existe pas");
}
$sql="update notes set nom_prenom='$np', genre='$genre', dc1=$dc1, dc2=$dc2, ds=$ds where id='$id';";
$res=mysqli_query($conn,$sql);
if ($res) {
    echo "Données insérées avec succès";
}
else{
    echo "Erreur : ".mysqli_error($conn);
}
echo "<div>";
echo "<a href='ListeEleves.php'>Annuler</a>";
echo"</div>";
?>