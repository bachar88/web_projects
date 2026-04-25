<?php
$dtd=$_POST["dtd"];
$dtf=$_POST["dtf"];
if (isset($_POST["l"])&&isset($_POST["nl"])) {
    $etat1=1;
    $etat2=0;
}
else if (isset($_POST["l"])) {
    $etat1=1;
    $etat2=1;
}
else{
    $etat1=0;
    $etat2=0;
}
$conn=mysqli_connect("127.0.0.1","root","","ges_col");
$sql="SELECT * FROM colis WHERE dateColis<='$dtf' AND dateColis>='$dtd' AND (etat=$etat1 OR etat=$etat2) ;";
$res=mysqli_query($conn,$sql);
echo "<table>";
echo "        <th>Colis</th>";
echo "        <th>Date dépot</th>";
echo "        <th>Destinataire</th>";
echo "        <th>Adresse Destinataire</th>";
echo "        <th>Etat</th>";
while ($tab=mysqli_fetch_array($res)) {
    echo "<tr>";
    echo "        <td>".$tab["idColis"]."</td>";
    echo "        <td>".$tab["dateColis"]."</td>";
    echo "        <td>".$tab["nomDest"]."</td>";
    echo "        <td>".$tab["adrDest"].$tab["codePostal"]."</td>";
    if ($tab["etat"]==1) {
        $et="Livré";
    }
    else{
        $et="Non livré";
    }
    echo "<td>$et</td>";
    echo "</tr>";
}
echo "</table>";