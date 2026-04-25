<?php
$conn=mysqli_connect("127.0.0.1","root","","vending_machine");
$sql="SELECT * FROM VendingMachine ;";
$res=mysqli_query($conn,$sql); 
echo "<h1 style=\"text-align:center;\">Liste des Machines</h1>";
echo "<div style=\"display:flex;flex-wrap:wrap;justify-content: center; width :900px;margin:0 auto;\">";
while ($vm=mysqli_fetch_array($res)) {
    if ($vm["HS"]==false) {
        echo "<div style=\"width:300px; margin:0 auto;border:solid black 1px;border-radius:5%;\">";
        echo"<img src=\"images/vending_machine01.jpg\" alt=\"vm\" style=\"border:solid transparent;border-radius:5%; margin-left:75px;\">";
        echo"<p><b>Ref : </b>$vm[RefVM]</p>";
        echo"<p><b>Adr. : </b>$vm[AdrVM]</p>";
        $s=intval($vm["NbrRangVM"])*intval($vm["CapRangVM"]);
        $sql1="SELECT SUM(QteDispo) AS qte FROM BoissonMachine WHERE RefVM=$vm[RefVM]; ";
        $res1=mysqli_query($conn,$sql1);
        $v=mysqli_fetch_array($res1);
        $t=(intval($v["qte"])/$s)*100;
        echo"<p><b>Boissons : </b>$v[qte]/$s ($t%)</p>";
        echo "<a href=\"info_machines.php\">Autres Informations...</a>";
        echo "</div>";
    }
}
echo "</div>";