<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Opération Compte</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body class="container">
  <h1>Opération Compte</h1>
  <?php
  $num=$_GET["numcpt"];
  $typ=$_GET["typeop"];
  $mnt=floatval($_GET["mnt"]);
  $conn=mysqli_connect("127.0.0.1","root","","banking");
  $sql="SELECT * FROM Compte WHERE NumCpt='$num';";
  $res=mysqli_query($conn,$sql);
  if (mysqli_num_rows($res)==0) {
    die("Numéro de compte incorrect $num!");
  }
  if ($typ=="VIR") {
    $numv=$_GET["numcpt-vir"];
    $sql="SELECT * FROM Compte WHERE NumCpt='$numv';";
    $res=mysqli_query($conn,$sql);
    if (mysqli_num_rows($res)==0) {
      die("Numéro de compte incorrect $numv!");
    }
  }
$sql="SELECT * FROM OperationsCompte WHERE NumCpt='$num';";
$res=mysqli_query($conn,$sql);
$s=0;
while ($tab=mysqli_fetch_array($res)) {
if ($tab["TypeOp"]=="V") {
  $s+=$tab["MontOp"];
}
else{
  $s-=$tab["MontOp"];
}
}
if ($s<$mnt) {
  die("Solde insuffisant pour réaliser cette opération!");
}
$dt= date("Y-m-d H:i:s");
if ($typ=="VIR") {
  $sql="INSERT INTO OperationsCompte( NumCpt,TypeOp,DateOp,MontOp) VALUES('$num','R','$dt',$mnt); ";
  $res=mysqli_query($conn,$sql);
  $sql="INSERT INTO OperationsCompte( NumCpt,TypeOp,DateOp,MontOp) VALUES('$numv','V','$dt',$mnt); ";
  $res=mysqli_query($conn,$sql);
  echo "Virement effectué avec succès!";
}
elseif($typ=="VER"){
  $sql="INSERT INTO OperationsCompte( NumCpt,TypeOp,DateOp,MontOp) VALUES('$num','V','$dt',$mnt); ";
  $res=mysqli_query($conn,$sql);
  echo "Versement effectué avec succès!";
}
else{
  $sql="INSERT INTO OperationsCompte( NumCpt,TypeOp,DateOp,MontOp) VALUES('$num','R','$dt',$mnt); ";
  $res=mysqli_query($conn,$sql);
  echo "Retrait effectué avec succès!";
}
$m=$s-$mnt;
echo "Solde final du compte N°$num est $m";
  ?>
</body>

</html>