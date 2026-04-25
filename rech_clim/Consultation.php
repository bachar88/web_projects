<?php
$id=intval($_POST["stat"]);
$donn=$_POST["donn"];
$conn=mysqli_connect("127.0.0.1","root","","rech_clim");
$sql="SELECT * FROM Mesure WHERE idStation=$id; ";
$res=mysqli_query($conn,$sql);
echo "<p></p>";
echo "<table>";    
echo "<th></th>";        
echo "<th></th>"; 
echo "<th></th>"; 
while ($tab=mysqli_fetch_array($res)) {
    echo "<tr>";
    echo "<td>".$tab["Saison"]."</td>";       
    echo "<td>".$tab["Annee"]."</td>";  
    if ($donn=="Pluie") {
        echo "<td>".$tab["Pluie"]."</td>";
    }        
    else{
       echo "<td>".$tab["Temperature"]."</td>";    
    }
    echo "</tr>";   
}  
echo "</table>";    