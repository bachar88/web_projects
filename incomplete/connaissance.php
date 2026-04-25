<style>
    .bleu{
    background-color: blue;
    width: 50px;
    height:50px;
}
.rouge{
    background-color: red;
    width: 50px;
    height:50px;
}
.vert{
    background-color: green;
    width: 50px;
    height:50px;
}
</style>
<?php
if (!isset($_POST["nom"] )|| !isset($_POST["genre"])){
    die("Erreur");    
}
$nom=$_POST["nom"];
$genre=$_POST["genre"];
$couleur=array();
if (isset($_POST["couleur"])) {
    $couleur=$_POST["couleur"];
}
if ($genre=="G") {
    echo "Bienvenue Mr $nom ";
}
else{
    echo "Bienvenue Mlle $nom ";
}
/* 
$t=array("G" => "M", "F" => "Mlle");
echo "Bienvenue ".$t[$genre]."$now";
*/
if (count($couleur)==0) {
    echo "Les couleurs vous importent peu.";
}
else if(count($couleur)==1){
    echo "Le ".$couleur[0]." est une belle couleur.";
}
else{
    echo "Vous voyez la vie en multicouleurs :".implode(",",$couleur);
}
foreach($couleur as $c) {
    echo "<div class=\"$c\"></div>";
}
