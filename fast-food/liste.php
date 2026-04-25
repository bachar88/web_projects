<?php
$conn=mysqli_connect("127.0.0.1","root","","fast");
echo "<h1>Liste des plats</h1>";
echo "<a href=\"fast-form.html\">+ Ajout plat...</a>";
$sql="select * from plats ;";
$res=mysqli_query($conn,$sql);
$nbr=mysqli_num_rows($res);
echo "<p>Nombre de plats : $nbr";
echo    "<table>";
echo    "<th>N°</th>";
echo    "<th>Plat</th>";
echo    "<th>Prix</th>";
echo    "<th></th>";
echo    "<th></th>";
if ($nbr==0) {
    echo "<tr>Aucune données disponible</tr>";
}
else {
    while($plat=mysqli_fetch_array($res)){
echo    "<tr>";
echo        "<td>".$plat["numpl"]."</td>";
echo        "<td>".$plat["nompl"]."</td>";
echo        "<td>".$plat["prixpl"]."</td>";
echo        "<td><a href=\"modif.php?num=$plat[numpl]\">modif</a></td>";
echo        "<td><a href=\"supp.php?num=$plat[numpl]\">supp</a></td>";
echo    "</tr>";
}
echo    "</table>";
}

?>