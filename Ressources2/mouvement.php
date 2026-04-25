<?php
$num=$_POST["num"];
$type=$_POST["type"];
$ag=$_POST["ag"];
$mon=floatval($_POST["mon"]);
$conn=mysqli_connect("127.0.0.1","root","","BD<243260>");
$sql="SELECT * FROM compte WHERE numero='$num';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)==0) {
    die("Erreur : compte inexistant");
}
    $sql="SELECT * FROM compte WHERE numero='$num';";
    $res=mysqli_query($conn,$sql);
    $tab=mysqli_fetch_row($res);
    $sol=$tab[3];
if ($type=='R') {
    if ($mon>$sol) {
        die("Erreur : Opération refusée");
    }
}
$date=date("Y-m-d h:i:s");
$sql="INSERT INTO operation VALUES('$ag','$num','$date','$type',$mon);";
$res=mysqli_query($conn,$sql);
if ($type=='R') {
    $sol=$sol-$mon;
}
else{
    $sol=$sol+$mon;
}
$sql="UPDATE compte SET solde=$sol WHERE numero='$num';";
$res=mysqli_query($conn,$sql);
echo "Opération effectuée avec succès";