<?php
$conn=mysqli_connect("127.0.0.1","root","","BD_Seisme");
$code=$_POST["stat"];
$nom=$_POST["reg"];
$date=$_POST["dt"];
$mag=$_POST["mag"];
$lat=$_POST["lat"];
$lon=$_POST["lon"];
$sql="SELECT NumReg FROM region WHERE NomReg='$nom';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0) {
    $tab=mysqli_fetch_row($res);
    $num=intval($tab[0]);
    $sql1="SELECT * FROM Seisme WHERE CodeSta='$code' AND NumReg=$num AND DateSeisme='$date';";
$res1=mysqli_query($conn,$sql1);
if (mysqli_num_rows($res1)!=0) {
    die("Activité déjà enregistrée");
}

    $sql="INSERT INTO Seisme VALUES('$code',$num,'$date',$lat,$lon,$mag);";
    $res=mysqli_query($conn,$sql);
    if ($res) {
        die("Activité enregistrée avec succès");
    }
}
$sql="INSERT INTO Region(NomReg) VALUES('$nom');";
$res=mysqli_query($conn,$sql);
$sql="SELECT NumReg FROM region WHERE NomReg='$nom';";
$res=mysqli_query($conn,$sql);
$tab=mysqli_fetch_row($res);
$num=intval($tab[0]);
$sql="INSERT INTO Seisme VALUES('$code',$num,'$date',$lat,$lon,$mag);";
$res=mysqli_query($conn,$sql);
echo "Région et activité enregistrées avec succès";