<?php
$conn=mysqli_connect("127.0.0.1","root","","vending_machine");
$sql="SELECT * FROM Boisson ORDER BY TypeB";
$res=mysqli_query($conn,$sql);
$tb="";
$s=0;
while ($boi=mysqli_fetch_array($res)) {
    if ($boi["TypeB"]!=$tb) {
        $s++;
        if ($boi["TypeB"]=="EA") {
            $typ="Eau";
        }
        elseif($boi["TypeB"]=="JU") {
            $typ="Jus";
        }
        else{
            $typ="Cidre";
        }
        if ($s>1) {
            echo "</div>";
        }
        echo "<h1 style=\"text-align:center;\">".$typ."</h1>";
        echo "<div style=\"display:flex;flex-wrap:wrap;justify-content: center; width :900px;margin:0 auto;\">";
        $tb=$boi["TypeB"];
    }
    echo "<div style=\"height=400px;width:210px;margin:35px;border:solid 1px black;border-radius:5%\">";
    echo "<img src=\"boissons/$boi[ImgB]\" width=\"200px\" height=\"250px\" style=\"border:solid transparent;border-radius:5%;\">";
    echo "<h3>".$boi["NomB"]."</h3>";
    $p=ceil($boi["PrixB"]*3.0)*0.5;
    echo "<p><b>Achat : </b>$boi[PrixB] DT-<b>Vente :</b> $p DT</p> ";
    $sql1="SELECT * FROM Emballage WHERE RefEm=$boi[RefEm]";
    $res1=mysqli_query($conn,$sql1);
    $tab=mysqli_fetch_array($res1);
    $v=floor($tab["VolEm"]*100);
    echo "<p><b>Volume : </b> $v cl</p>";
    echo "</div>";
}