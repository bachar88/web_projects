<?php
$conn=mysqli_connect("127.0.0.1","root","","eval_voit");
$sql="SELECT Libelle,SUM(securite)/COUNT(securite) AS s,AVG(conduite) AS c,AVG(confort) AS co,COUNT(*) AS Nb
    FROM evaluation AS e,modeleVoiture AS m WHERE e.idModele=m.idModele
    GROUP BY e.idModele";
$res=mysqli_query($conn,$sql);
echo "<table border='2px'>";
echo "<th>Modèle</th>";
echo "<th>Sécurité</th>";
echo "<th>Conduite</th>";
echo "<th>Confort</th>";
echo "<th>Nbr tests</th>";
while ($tab=mysqli_fetch_array($res)) {
    echo "<tr>";
    echo "<td>".$tab["Libelle"]."</td>";
    echo "<td>".$tab["s"]."</td>";
    echo "<td>".$tab["c"]."</td>";
    echo "<td>".$tab["co"]."</td>";
    echo "<td>".$tab["Nb"]."</td>";
    echo "</tr>";
}
echo "</table>";