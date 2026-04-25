<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recherche Compte</title>
</head>

<body class="container">
  <h1>Recherche Comptes</h1>
  <?php
  $cin=$_GET["numcin"];
  $conn=mysqli_connect("127.0.0.1","root","","banking");
  $sql="SELECT * FROM Client WHERE CinCl='$cin';";
  $res=mysqli_query($conn,$sql);
  if (mysqli_num_rows($res)==0) {
    echo "Numéro de CIN introuvable!";
  }
$tab=mysqli_fetch_array($res);
echo "<fieldset>";
echo "    <legend>Informations Client</legend>";
echo "    <p><b>CIN</b> : $cin</p>";
echo "    <p><b>Nom & Prénom</b> :".$tab["NomCl"]." ".$tab["PrenomCl"]."</p>";
echo "    <p><b>Téléphone : </b> : ".$tab["TelCl"]." </p>";
echo "  </fieldset>";
echo "  <fieldset>";
echo "    <legend>Informations Comptes</legend>";
echo "    <table border='2px'>";
echo"      <th>N° Compte</th>";
echo"      <th>Type Compte</th>";
echo"      <th>Solde</th>";
echo"      <th>Opérations</th>";
$sql="SELECT * FROM Compte AS c,OperationsCompte AS o WHERE c.NumCpt=o.NumCpt AND CinCl='$cin';";
$res=mysqli_query($conn,$sql);
while ($tab=mysqli_fetch_array($res)) {
  echo"      <tr>";
  $ch=$tab["NumCpt"];
  $ch=substr($ch,15,20);
  echo"        <td><a href=\"#\">$ch</a></td>";
  echo"        <td>".$tab["TypeCpt"]."</td>";
  echo"        <td>".$tab["MontOp"]."</td>";
  echo"        <td><a href=\"#\">Retrait</a><a href=\"#\">Versement</a><a href=\"#\">Virement</a></td>";
  echo"      </tr>";
  }
echo"    </table>";
echo"  </fieldset>";
?>
</body>
</html>