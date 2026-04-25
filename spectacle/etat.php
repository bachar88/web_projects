<?php
$conn=mysqli_connect("127.0.0.1","root","","spectacle");
$sql="SELECT Titre,Libelle,DateSpectacle from spectacle as s,salle as sa,piece as p 
where  s.IdPiece=p.IdPiece and s.IdSalle=sa.IdSalle ORDER BY DateSpectacle,Titre; ";
$res=mysqli_query($conn,$sql);
$i=0;
echo "<table border=\"1\">";
echo        "<th>N° d'ordre</th>";
echo        "<th>Titre de la pièce</th>";
echo        "<th>Libellé de la salle</th>";
echo        "<th>Date du spectacle</th>";
while($tab=mysqli_fetch_array($res)){
$i+=1;
echo "   <tr>" ;
echo "   <td>".$i."</td>";
echo "   <td>".$tab["Titre"]."</td>";
echo "   <td>".$tab["Libelle"]."</td>";
echo "   <td>".$tab["DateSpectacle"]."</td>";
echo "   </tr>";
}
echo "</table>";