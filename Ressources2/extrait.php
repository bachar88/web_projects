<?php
$num=$_POST["num"];
$dd=$_POST["dd"];
$df=$_POST["df"];
$conn=mysqli_connect("127.0.0.1","root","","BD<243260>");
$sql="SELECT * FROM compte WHERE numero='$num';";
$res=mysqli_query($conn,$sql);
$tab=mysqli_fetch_row($res);
$sol=$tab[3];
echo "<p><b><em>Solde :</em></b> $sol</p>";
$d=0;
$r=0;
$sql="SELECT * FROM operation WHERE numero='$num' AND dateOp<='$df' AND dateOp>='$dd'; ";
$res=mysqli_query($conn,$sql);
while ($tab=mysqli_fetch_array($res)) {
    if ($tab["nature"]=='D') {
        $d=$d+$tab["montant"];
    }
    else{
        $r=$r+$tab["montant"];
    }
}
echo "<p><b><em>Total Dépot :</em></b> $d</p>";
echo "<p><b><em>Total retarit :</em></b> $r</p>";
echo "<table>";
echo "<th>Date</th>";
echo "<th>Nature Opération</th>";
echo "<th>Montant</th>";
while ($tab=mysqli_fetch_array($res)) {
    echo "<tr>";
    echo "<td>".$tab["dateOp"]."</td>";
    echo "<td>".$tab["nature"]."</td>";
    echo "<td>".$tab["montant"]."</td>";
    echo "</tr>";
}
echo "</table>";