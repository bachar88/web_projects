<?php
$conn=mysqli_connect("127.0.0.1","root","","sti");
$sql="select * from notes order by nom_prenom;";
$res=mysqli_query($conn,$sql);
$nbe=mysqli_num_rows($res);
echo "<p> Nombre d'élèves : $nbe</p>";
echo"<table>";
echo" <tr>";
echo"<th>id</th>";
echo"<th>Nom & Prenom</th>";
echo"<th>Genre</th>";
echo"<th>DC1</th>";
echo"<th>DC2</th>";
echo"<th>DS</th>";
echo"</tr>";
while ($eleve=mysqli_fetch_array($res) ){
    echo"<tr>";
echo"    <td>". $eleve["id"] ."</td>";
echo"    <td>".$eleve ["nom_prenom"]."</td>";
echo"    <td>".$eleve["genre"]."</td>";
echo "   <td>".$eleve["dc1"]."</td>";
echo  "  <td>".$eleve["dc2"]."</td>";
echo   " <td>".$eleve["ds"]."</td>";
echo"</tr>";}
echo"</table>";

