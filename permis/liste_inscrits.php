<?php
$conn=mysqli_connect("127.0.0.1","root","","conduite");
$sql="SELECT * FROM inscricode AS i, candidat AS c WHERE i.matricule=c.matricule";
$res=mysqli_query($conn,$sql);
echo "<h1>Liste des inscrits</h1>";
echo    "<table>";
echo    "<th>Date</th>";
echo    "<th>Type Permis</th>";
echo    "<th>Matricule</th>";
echo    "<th>Nom & Prénom</th>";
while($tab=mysqli_fetch_array($res)){
    echo    "<tr>";
    echo        "<td>".$tab["date_inscri"]."</td>";
    echo        "<td>".$tab["type_permis"]."</td>";
    echo        "<td>".$tab["matricule"]."</td>";
    echo        "<td>".$tab["nomprenom"]."</td>";
    echo    "</tr>";
    }
echo    "</table>";