<?php
$ann=intval($_POST["ann"]);
$stat=$_POST["stat"];
$conn=mysqli_connect("127.0.0.1","root","","BD_Seisme");
$sql="SELECT * FROM seisme AS s, Region AS r WHERE CodeSta='$stat' AND YEAR(DateSeisme)=$ann AND r.NumReg=s.NumReg;";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)==0) {
    die("Aucune activité sismique enregistrée");
}
echo "<table>";
echo "<th>Date et heure</th>";
echo "<th>Magnitude(Deg.Richter)</th>";
echo "<th>Nom Région</th>";
while ($tab=mysqli_fetch_array($res)) {
    echo "<tr>";
echo "    <td>".$tab["DateSeisme"]."</td>";
echo "    <td>".$tab["Magnitude"]."</td>";
echo "    <td>".$tab["NomReg"]."</td>";
echo "</tr>";
}
echo "</table>";