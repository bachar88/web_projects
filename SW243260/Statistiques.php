<?php
$th=$_POST["th"];
$conn=mysqli_connect("127.0.0.1","root","","bd243260");
mysqli_set_charset($conn,"utf8");
$sql="SELECT * FROM sondage WHERE NumS=$th;";
$res=mysqli_query($conn,$sql);
$tab=mysqli_fetch_array($res);
$dt=date("Y-m-d H:i:s");
if ($dt<$tab["DateDebut"]) {
    die("Sondage non encore lancé !");
}
$sql="SELECT * FROM Reponse WHERE NumS=$th;";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)==0) {
    die("Aucune participation enregistrée à ce moment");
}
$m=0;
$f=0;
$sql="SELECT * FROM Participant;";
$res=mysqli_query($conn,$sql);
while ($tab=mysqli_fetch_array($res)) {
    if ($tab["Genre"]=='F') {
        $f++;
    }
    else{
        $m++;
    }
}
$tm=$m+$f;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Statistiques du sondage</h1>
    <h3>Nombre total des participants au sondage :<?php echo "$tm"; ?></h3>
    <h3>Nombre des femmes :<?php echo "$f"; ?></h3>
    <h3>Nombre des hommes :<?php echo"$m"; ?></h3>
    <table>
        <tr>
            <th colspan="2"></th>
            <th colspan="3">Pourcentages</th>
        </tr>
        <tr>
            <th>N°</th>
            <th>Question</th>
            <th>"Oui"</th>
            <th>"Non"</th>
            <th>"Sans avis"</th>
        </tr>
        <?php
        $sql="SELECT NumQ,Contenu FROM Question WHERE NumS=$th;";
        $res=mysqli_query($conn,$sql);
        while ($tab1=mysqli_fetch_array($res)) {
            $sql1="SELECT COUNT(*)AS cnt FROM Reponse WHERE NumQ=$tab1[NumQ] AND NumS=$th AND Rep='O';";
            $res1=mysqli_query($conn,$sql1);
            $tab=mysqli_fetch_array($res1);
            $o=$tab["cnt"];
            echo "O = $o";
            $sql2="SELECT COUNT(*)AS cnt FROM Reponse WHERE NumQ=$tab1[NumQ] AND NumS=$th AND Rep='N';";
            $res2=mysqli_query($conn,$sql2);
            $tab2=mysqli_fetch_array($res2);
            $n=$tab2["cnt"];
            echo "N = $n";
            $sql3="SELECT COUNT(*)AS cnt FROM Reponse WHERE NumQ=$tab1[NumQ] AND NumS=$th AND Rep='S';";
            $res3=mysqli_query($conn,$sql3);
            $tab3=mysqli_fetch_array($res3);
            $s=$tab3["cnt"];
            echo "S = $s";
            $t=$o+$n+$s;
            $o=$o*100/$t;
            $n=$n*100/$t;
            $s=$s*100/$t;
            echo "<tr>";
            echo "<td>".$tab1["NumQ"]."</td>";
            echo "<td>".$tab1["Contenu"]."</td>";
            echo "<td>".$o."</td>";
            echo "<td>".$n."</td>";
            echo "<td>".$s."</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>