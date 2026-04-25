<?php
$num=$_POST["num"];
$id=intval($_POST["mod"]);
$sec=intval($_POST["sec"]);
$con=intval($_POST["con"]);
$conf=intval($_POST["conf"]);
$conn=mysqli_connect("127.0.0.1","root","","eval_voit");
$sql="SELECT * FROM testeur WHERE numPermis='$num'; ";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)==0) {
    die("Testeur non inscrit");
}
$sql="SELECT * FROM evaluation WHERE numPermis='$num' and idModele=$id; ";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0) {
    die("Vous avez déjà testé ce modèle");
}
$date=date("Y-m-d h:i:s");
$sql="INSERT INTO evaluation VALUES('$num',$id,'$date',$sec,$con,$conf);";
$res=mysqli_query($conn,$sql);
if ($res) {
    echo "Evaluation enregistrée avec succès";
}