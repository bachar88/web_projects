<?php
$conn=mysqli_connect("127.0.0.1","root","","sti");
$sql="select * from notes order by nom_prenom;";
$res=mysqli_query($conn,$sql);
$nbr=mysqli_num_rows($res);
echo "Nombre d'élèves : $nbr ";
echo "<table border='2px'>";
echo "<th>id</th>";
echo "<th>Nom & Prénom</th>";
echo "<th>Genre</th>";
echo "<th>DC1</th>";
echo "<th>DC2</th>";
echo "<th>DS</th>";
echo "<th>Moyenne</th>";
echo "<th></th>";
echo "<th></th>";
while ($eleve= mysqli_fetch_array($res) ) {
echo    "<tr>";
echo        "<td>".$eleve["id"]."</td>";
echo        "<td>".$eleve["nom_prenom"]."</td>";
echo        "<td>".$eleve["genre"]."</td>";
echo        "<td>".$eleve["dc1"]."</td>";
echo        "<td>".$eleve["dc2"]."</td>";
echo        "<td>".$eleve["ds"]."</td>";
echo        "<td>".(($eleve["dc1"]+$eleve["dc2"]+2*$eleve["ds"])/4)."</td>";
echo "<td><a href=\"FormModif.php?id=$eleve[id]\"><img src=\"img1.jpg\" style =\"height: 25px; height: 25px;\"></a></td>";
echo "<td><a href=\"FormDelete.php?id=$eleve[id]\"><img src=\"img2.jpg\" style= \"height: 25px; height: 25px;\"></a></td>";
echo    "</tr>";
}
echo "</table>";
echo "<a href=\"FormAjoutEleve.html\">Ajouter un élève</a>";
?>