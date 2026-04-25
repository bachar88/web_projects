<?php
$conn=mysqli_connect("127.0.0.1","root","","BD_Seisme");
$sql="SELECT NomSta,COUNT(*) AS NB_seisme,MAX(magnitude) AS max FROM seisme AS s, station AS st WHERE s.CodeSta=st.CodeSta 
GROUP BY s.CodeSta ;";
$res=mysqli_query($conn,$sql);
echo "<table>";
echo "<th>Nom Station</th>";
echo "<th>Nombre de séisme</th>";
echo "<th>Magnitude maximale</th>";
while ($tab=mysqli_fetch_array($res)) {
    echo "<tr>";
echo "    <td>".$tab["NomSta"]."</td>";
echo "    <td>".$tab["NB_seisme"]."</td>";
echo "    <td>".$tab["max"]."</td>";
echo "</tr>";
}
echo "</table>";