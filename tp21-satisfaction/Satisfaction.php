<?php
$num=intval($_POST["num"]);
$forma=intval($_POST["forma"]);
$niv=intval($_POST["niv"]);
$conn=mysqli_connect("127.0.0.1","root","","satisfaction");
mysqli_set_charset($conn,"UTF8");
$sql="SELECT * FROM participant WHERE NumInscript=$num;";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)==0){
    die("Participant non inscrit");
}
$dt= date("Y-m-d H:i:s");
$sql="INSERT INTO questionnaire VALUES($num,$forma,'$dt',$niv);";
$res=mysqli_query($conn,$sql);
if ($res){
    echo "Questionnaire enregistré avec succès !";
}
$sql="SELECT q.CodeForm AS code,Theme,COUNT(*) AS nbr FROM questionnaire AS q, formation AS f
    WHERE q.CodeForm=f.CodeForm AND NiveauSat>=4
    GROUP BY q.CodeForm
    ORDER BY nbr DESC;";
$res=mysqli_query($conn,$sql);
echo"<table>"; 
echo"<th>N°</th>";
echo"<th>Formation</th>";
echo"<th>Nombre de réponses positives</th>";
$i=1;
while ($tab=mysqli_fetch_array($res)) {
    echo"<tr>";
    echo"<td>".$i."</td>";
    echo"<td>".$tab["Theme"]."</td>";
    echo"<td>".$tab["nbr"]."</td>";
    echo"</tr>";
    $i=$i+1;
}

echo"</table>";