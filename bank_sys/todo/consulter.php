<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Consulter Solde</title>
</head>

<body class="container">
  <h1>Consulter Solde Compte</h1>
  <?php
  $num="249044759716477".$_GET["numcpt"];
  $date=$_GET["sdt"];
  $conn=mysqli_connect("127.0.0.1","root","","banking");
  $sql="SELECT * FROM Client AS c, Compte AS co WHERE c.CinCl=co.CinCl AND NumCpt='$num';";
  $res=mysqli_query($conn,$sql);
  $tab=mysqli_fetch_array($res);
echo "  <fieldset>";
echo "  <legend>Informations Client</legend>";
echo "  <p><b>CIN : </b>".$tab["CinCl"]."</p>";
echo "  <p><b>Nom & Prénom : </b>".$tab["NomCl"]. $tab["PrenomCl"]."</p>";
echo "  <p><b>Téléphone : </b>".$tab["TelCl"]."</p>";
echo "  </fieldset>";
$sql="SELECT * FROM Compte WHERE NumCpt='$num';";
$res=mysqli_query($conn,$sql);
$tab=mysqli_fetch_array($res);
echo "  <fieldset>";
echo "  <legend>Informations Compte</legend>";
echo "  <p><b>Numéro Compte : </b>".$_GET["numcpt"]."</p>";
echo "  <p><b>Type Compte : </b>".$tab["TypeCpt"]."</p>";
$sql="SELECT MIN(DateOp) AS dt FROM OperationsCompte WHERE NumCpt='$num';";
$res=mysqli_query($conn,$sql);
$tab=mysqli_fetch_array($res);
$dt=$tab["dt"];
echo "  <p><b>Date Création : </b></p>";
echo "  </fieldset>";
echo "  <fieldset>";
echo "<table>";
echo "<th>Date</th>";
echo "<th>Libellé</th>";
echo "<th>Débit</th>";
echo "<th>Crédit</th>";
$sql="SELECT * FROM OperationsCompte WHERE DateOp=<'$dt';";
$res=mysqli_query($conn,$sql);
$s=0;
while ($tab=mysqli_fetch_array($res)) {
if ($tab["TypeOp"]=="V") {
  $s+=$tab["MontOp"];
}
else{
  $s-=$tab["MontOp"];
}
echo"<tr>";
echo"  <td>Solde au $date</td>";
echo"  <td></td>";
if ($s>0) {
  echo"  <td></td>";
  echo"  <td>$s</td>";
}
else{
  echo"  <td>$s</td>";
  echo"  <td></td>";
}
echo"  </tr>";
}
$sql="SELECT * FROM OperationsCompte WHERE DateOp>='$dt';";
$res=mysqli_query($conn,$sql);
while ($tab=mysqli_fetch_array($res)) {
echo"  <tr>";
echo"  <td>".$tab["DateOp"]."</td>";
echo"  <td>".$tab["LibOp"]."</td>";
if ($tab["TypeOp"]=="V") {
  echo"  <td></td>";
  echo"  <td>".$tab["MontOp"]."</td>";
}
else{
  echo"  <td>".$tab["MontOp"]."</td>";
  echo"  <td></td>";
}
echo"  </tr>";
}
echo "</table>";
echo "  </fieldset>";
echo"<a href=\"op_compte.html?type=\"Retrait\"\">Retrait</a>";
echo"<a href=\"op_compte.html?type=\"Versement\"\">Versement</a>";
echo"<a href=\"op_compte.html?type=\"Virement\"\">Virement</a>";
  ?>
</body>

</html>