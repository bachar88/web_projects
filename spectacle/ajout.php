<?php
$piece=$_POST["piece"];
$salle=$_POST["salle"];
$y=$_POST["yy"];
$m=$_POST["dd"];
$d=$_POST["jj"];
$date=$y."-".$m."-".$d;
$conn=mysqli_connect("127.0.0.1","root","","spectacle");
$sql="SELECT * from spectacle where DateSpectacle='$date' and IdSalle='$salle'; ";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0) {
    die("Salle non disponible");
}
$sql="SELECT * from spectacle where DateSpectacle='$date' and IdPiece=$piece; ";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0) {
    die("Pièce déjà programmée");
}
$sql="INSERT INTO spectacle(IdPiece, DateSpectacle, IdSalle) values('$piece','$date','$salle');";
$res=mysqli_query($conn,$sql);
if ($res) {
    echo "Ajout effectué avec succès";
}
else{
    echo "Erreur : ".mysqli_connect_error($conn);
}