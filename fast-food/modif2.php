<?php
    if (!isset($_POST["numpl"])) {
        die("veuillez réessayer :(");
    }
    if (!isset($_POST["nompl"])) {
        die("veuillez réessayer :(");
    }
    if (!isset($_POST["prixpl"])) {
        die("veuillez réessayer :(");
    }
    $conn=mysqli_connect("127.0.0.1","root","","fast");
    $num=intval($_POST["numpl"]);
    $nom=mysqli_real_escape_string($conn,$_POST["nompl"]);
    $prix=doubleval($_POST["prixpl"]);
    $sql = "UPDATE plats
    SET nompl = '$nom',
    prixpl = '$prix'
    WHERE numpl = '$num';";
    $res=mysqli_query($conn,$sql);
    if (!$res) {
        echo "Erreur : ".mysqli_connect_error($conn);

    }
    $nbr=mysqli_affected_rows($conn);
    echo "<p>$nbr plat a été inséré</p>";
    echo"<a href=\"liste.php\">liste des plats</a>";

?>