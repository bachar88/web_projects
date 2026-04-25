<?php
$titre=$_GET["hotel"];
$date=$_GET["date"];
$conn=mysqli_connect("127.0.0.1","root","","khaireddine");
$sql="select * from hotel where id_hotel='$titre';";
$res=mysqli_query($conn,$sql);
$tab=mysqli_fetch_array($res);
$et=substr("*****",0,intval($tab["nb_etoiles"]));
echo "<h3>Hotel  : </h3> $tab[titre]";
echo "<h3>Région  : </h3> $tab[region]";
$sql="select count(*) as nb_ch,sum(nb_lits)as nb_l from chambre where id_hotel='$titre';";
$res=mysqli_query($conn,$sql);
$tab=mysqli_fetch_array($res);
echo "<h3>Capacité  : </h3> $tab[nb_ch] chambres $tab[nb_l] lits";
echo "<h3>Date  : </h3> $date";
$sql="select count(id_chambre) as ch_res from reservation as r, chambre as c where c.id_chambre=r.id_chambre and id_hotem='$titre'; ";
$res=mysqli_query($conn,$sql);
$tab1=mysqli_fetch_array($res);
$nb_lib=$tab["nb_ch"]-$tab1["ch_res"];
echo "<h3>Nombre de chambres  : </h3>$nb_lib libres et $tab1[ch_res] réservés";
echo "<table>";
echo  "<th>Etage</th>";
echo   "<th>N°Chambres</th>";
echo    "<th>Nbre Lits</th>";
$sql="select distinct(num_etage) from chambre where id_hotel='$titre' order by num_etage;";
$res=mysqli_query($conn,$sql);
while ($tab=mysqli_fetch_array($res)) {
    $sql="select * from chambre where id_hotel='$id_hotel' and id_chambre not in (select id_chambre from reservation as r, chambre as c where id_hotel='$id_hotel' and r.id_chambre=c.id_chambre and date_arr<='$date' and date_dep>'$date' and num_etage=$tab[num_etage]); ";
    $res1=mysqli_query($conn,$sql);
    $ch="";
    $nb_lits=0;
    while ($tab1=mysqli_fetch_array($res1)) {
        $ch.=$tab1["num_ch"];
        $nb_lits+=$tab1["nb_lits"];
    }
    echo    "<tr>";
    echo    "<td>".$tab["num_etage"]."</td>";
    echo    "<td>".$ch."</td>";
    echo    "<td>".$nb_lits."</td>";
    echo    "</tr>";
}
echo    "</table>";
?>