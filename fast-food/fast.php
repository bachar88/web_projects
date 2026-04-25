<?php
$conn=mysqli_connect("127.0.0.1","root","","fast");
$nom=mysqli_real_escape_string($conn,$_POST["nom"]);
$prix=doubleval($_POST["prix"]);
if (!isset($nom)|| !isset($prix)) {
    die("Veillez remplir le formulaire");
}
$sql="SELECT * FROM plats WHERE nompl='$nom' ;";
$res=mysqli_query($conn,$sql);
if(mysqli_num_rows($res)!=0){
    die("Plat déjà existant");
}
$sql="insert into plats(nompl,prixpl) values('$nom',$prix);"; 
$res=mysqli_query($conn,$sql);
if (!$res) {
    echo "Erreur : ".mysqli_connect_error();
}
else {
    echo "Plat inséré avec succès";
}
echo "<a href=\"liste.php\">Liste des plats</a>";
?>