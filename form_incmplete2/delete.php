<?php
$id=$_POST["id"];
$conn=mysqli_connect("127.0.0.1","root","","sti");
$sql="select * from notes where id='$id';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)==0) {
    die("Identifiant n'existe pas");
}
$sql="delete from notes where id='$id';";
$res=mysqli_query($conn,$sql);
if ($res) {
    echo " Suppression avec succès ;)";
}
else {
    echo "Erreur : ".mysqli_error($conn);
}
echo "<div>";
echo "<a href='ListeEleves.php'>Annuler</a>";
echo"</div>";
?>