<!-- TODO: A faire-->
<?php
$lib=$_POST["lib"];
$cat=$_POST["cat"];
$pa=$_POST["pa"];
$pv=$_POST["pvh"];
$tva=$_POST["tva"];
$qte=$_POST["qte"];
$conn=mysqli_connect("127.0.0.1","root","","ventes_articles");
$sql="SELECT * FROM articles WHERE libArt='$lib';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)!=0) {
    die("Article déjà existant");
}
$sql="INSERT INTO articles(libArt,idCat,achat,vente,tva,qtestock) VALUES('$lib',$cat,$pa,$pv,$tva,$qte);";
$res=mysqli_query($conn,$sql);
if ($res) {
    echo "Succès de l'insrtion";
}