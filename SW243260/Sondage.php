<?php
$mail=$_POST["mail"];
$mdp=$_POST["mdp"];
$g=$_POST["g"];
$conn=mysqli_connect("127.0.0.1","root","","bd243260");
mysqli_set_charset($conn,"utf8");
$sql="SELECT * FROM Participant WHERE Mail='$mail';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0) {
    $tab=mysqli_fetch_array($res);
if ($tab["Mdp"]!=$mdp) {
    die("Erreur d'authentification");
}
$id=$tab["IdParticipant"];
$r1=$_POST["c1"];
$r1=substr($r1,1,1);
$r2=$_POST["c2"];
$r2=substr($r2,1,1);
$r3=$_POST["c3"];
$r3=substr($r3,1,1);
$sql="SELECT * FROM Reponse WHERE IdParticipant=$id AND((NumQ=1 AND NumS=1) OR (NumQ=2 AND NumS=1) OR (NumQ=3 AND NumS=1));";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0) {
    $sql="UPDATE Reponse SET Rep='$r1' WHERE IdParticipant=$id AND NumQ=1 AND NumS=1 ";
    $res=mysqli_query($conn,$sql);
    $sql="UPDATE Reponse SET Rep='$r2' WHERE IdParticipant=$id AND NumQ=2 AND NumS=1 ";
    $res=mysqli_query($conn,$sql);
    $sql="UPDATE Reponse SET Rep='$r3' WHERE IdParticipant=$id AND NumQ=3 AND NumS=1 ";
    $res=mysqli_query($conn,$sql);
    die("Mise à jour effectuée avec succès");
}
else {
    $sql="INSERT INTO Reponse VALUES(1,1,$id,'$r1');";
    $res=mysqli_query($conn,$sql);
    $sql="INSERT INTO Reponse VALUES(2,1,$id,'$r2');";
    $res=mysqli_query($conn,$sql);
    $sql="INSERT INTO Reponse VALUES(3,1,$id,'$r3');";
    $res=mysqli_query($conn,$sql);
    die("Participation au sondage effectuée avec succès");
}
}
$r1=$_POST["c1"];
$r1=substr($r1,1,1);
$r2=$_POST["c2"];
$r2=substr($r2,1,1);
$r3=$_POST["c3"];
$r3=substr($r3,1,1);
$sql="INSERT INTO Participant(Mail,Mdp,Genre) VALUES('$mail','$mdp','$g');";
$res=mysqli_query($conn,$sql);
$sql="SELECT * FROM Participant WHERE Mail='$mail';";
$res=mysqli_query($conn,$sql);
$tab=mysqli_fetch_array($res);
$id=$tab["IdParticipant"];
$sql="INSERT INTO Reponse VALUES(1,1,$id,$r1);";
$res=mysqli_query($conn,$sql);
$sql="INSERT INTO Reponse VALUES(2,1,$id,$r2);";
$res=mysqli_query($conn,$sql);
$sql="INSERT INTO Reponse VALUES(3,1,$id,$r3);";
$res=mysqli_query($conn,$sql);