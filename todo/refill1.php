<?php
$conn=mysqli_connect("127.0.0.1","root","","vending_machine");
mysqli_set_charset($conn,"utf8");
$mach=intval($_POST["mach"]);
$sql="SELECT * FROM VendingMachine WHERE RefVM=$mach";
$res=mysqli_query($conn,$sql);
$tab=mysqli_fetch_array($res);
if ($tab["HS"]==true) {
    die("La machine est hors service.");
}
$s=intval($tab["CapRangVM"]);
$qte=intval($_POST["qte"]);
if ($qte>$s) {
    die("La quantité dépasse la capacité d'une rangée.");
}
$num=intval($_POST["numr"]);
$boi=intval($_POST["boi"]);
$sql="SELECT * FROM boisson WHERE RefB=$boi;";
$res=mysqli_query($conn,$sql);
$b=mysqli_fetch_array($res);
$prix=$b["PrixB"];
$sql="SELECT * FROM boissonmachine WHERE RefVM=$mach AND NumR=$num;";
$res=mysqli_query($conn,$sql);
$tab=mysqli_fetch_array($res);
$qt=$tab["QteDispo"];
if ($qt==0) {
    $sql="INSERT INTO boissonmachine VALUES($mach,$boi,$num,$qte,$prix); ";
    $res=mysqli_query($conn,$sql);
    if ($res) {
        echo "$qte $b[NomB] sont chargés dans la rangée n°$num";
    }
}
elseif ($tab["RefB"]==$boi or isset($_POST["forc"])){
    $sql="UPDATE boissonmachine SET RefB=$boi, QteDispo=$qte WHERE RefVM=$mach AND NumR=$num;";
    $res=mysqli_query($conn,$sql);
    echo "Mise à jour avec succès";
}
else {
    echo "Cette rangée n'est pas vide, elle contient déjà $qte $b[NomB]!";
}