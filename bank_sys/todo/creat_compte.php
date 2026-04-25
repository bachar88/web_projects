<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Création d'un nouveau compte</title>
</head>

<body class="container">
  <h1>Création d'un nouveau compte</h1>
  <?php
  $cin=$_POST["numcin"];
  $nom=$_POST["nom"];
  $prenom=$_POST["prenom"];
  $tel=$_POST["tel"];
  $typ=$_POST["typecpt"];
  $mnt=floatval($_POST["mnt"]);
  $conn=mysqli_connect("127.0.0.1","root","","banking");
  $sql="SELECT * FROM Client WHERE CinCl='$cin'";
  $res=mysqli_query($conn,$sql);
  if (mysqli_num_rows($res)==0) {
    echo "Numéro de CIN introuvable ['$cin']";
    $sql="INSERT INTO Client VALUES('$cin','$nom','$prenom','$tel'); ";
    $res=mysqli_query($conn,$sql);
    if ($res) {
      echo "Nouveau client créé";
    }
  }
  else {
    $sql="UPDATE Client SET NomCl='$nom',PrenomCl='$prenom',TelCl='$tel' WHERE CinCl='$cin'; ";
    $res=mysqli_query($conn,$sql);
    if ($res) {
      echo "Informations client mises-à-jour!";
    }
  }
  $sql="SELECT * FROM Compte ORDER BY NumCpt DESC;";
  $res=mysqli_query($conn,$sql);
  $row=mysqli_fetch_row($res);
  $nu=$row[0];
  if ($nu[19]=="9") {
    $num=substr($nu,0,18)."10";
  }
  else{
    $a=intval($nu[19]);
    $a=$a+1;
    $num=substr($nu,0,19).$a;
  }
  $sql="INSERT INTO Compte VALUES('$num','$typ','$cin');";
  $res=mysqli_query($conn,$sql);
  if ($res) {
    echo "Le compte numéro '$num' vient d'être 
    créé!";
  }
  $dt= date("Y-m-d H:i:s");
  $sql="INSERT INTO OperationsCompte(NumCpt,LibOp,TypeOp,DateOp,MontOp) VALUES('$num','Creation Compte','V','$dt',$mnt);";
  $res=mysqli_query($conn,$sql);
  if ($res) {
    echo "Un montant de $mnt dinars vient d'être déposé dans ce compte!";
  }
  ?>
</body>

</html>