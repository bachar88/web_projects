<?php
$cin=$_POST["cin"];
$code=intval($_POST["code"]);
$dur=intval($_POST["dur"]);
$conn=mysqli_connect("127.0.0.1","root","","BD_TP10");
$sql="SELECT * FROM habit WHERE codeHab=$code; ";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)==0) {
    die("Erreur : habit inexistant");
}
$sql="SELECT * FROM habit WHERE codeHab=$code AND disponible='N' ; ";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0) {
    die("Erreur : habit  déjà loué");
}
$sql="SELECT * FROM client WHERE cin=$cin; ";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)==0) {
    die("Erreur : client inexistant");
}
$date= date('d/m/Y H:i:s');
$sql="INSERT INTO location(dateLoc,codeHab,cin,duree) VALUES ('$date',$code,'$cin',$dur);";
$res=mysqli_query($conn,$sql);
$sql="UPDATE habit SET disponible='N' WHERE codeHab=$code;";
$res=mysqli_query($conn,$sql);
echo "Location effectuée avec succès";