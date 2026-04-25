<?php
$conn=mysqli_connect("127.0.0.1","root","","sti");
$sql="select id,nom_prenom from notes;";
$res=mysqli_query($conn,$sql);
echo "<form action='notation.php' method='post'>";
echo "<div class='inp'>";
echo "<select name='nom'>";
echo "<option value=''>Faire un choix </option>";
while ($eleve=mysqli_fetch_array($res)) {
    echo "<option value=".$eleve["id"].">" .$eleve["nom_prenom"]." </option>";

}
echo "</select>";
echo "</div>";
echo "<div class='inp'>";
echo "<input type='number' name='dc1' id='dc1' min='0' max='20' step='0.25'>";
echo "<input type='number' name='dc2' id='dc2' min='0' max='20' step='0.25'>";
echo "<input type='number' name='ds' id='ds' min='0' max='20' step='0.25'>";
echo "</div>";
echo "<button type='submit'>Affecter</button>";
echo "<a href='ListeEleves.php'>Annuler</a>";
echo"</form>";
?>
