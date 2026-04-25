<?php
$id=$_POST["nom"];
$dc1=doubleval($_POST["note1"]);
$dc2=doubleval($_POST["note2"]);
$ds=doubleval($_POST["notes"]);
$conn=mysqli_connect("127.0.0.1","root","","sti");
$sql="select * from notes where id='$id';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)==0) {
    die("Erreur : ".mysqli_error($conn));
}
$sql="update notes set dc1=$dc1,dc2=$dc2,ds=$ds where id='$id';";
$res=mysqli_query($conn,$sql);
if ($res){
    echo "Mise à jour effectuée";
}
else {
    echo "Erreur".mysqli_error($conn);
}