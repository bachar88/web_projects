<?php
    if (!isset($_GET["num"])) {
        die("veuillez réessayer :(");
    }
    $num=intval($_GET["num"]);
    $conn=mysqli_connect("127.0.0.1","root","","fast");
    $sql="select * from plats where numpl='$num';";
    $res=mysqli_query($conn,$sql);
    if ($res === false) {
        die("Erreur : " . mysqli_error($conn));}
    if (mysqli_num_rows($res)==0) {
        die("ce plat n'existe pas");
    }
    $plat=mysqli_fetch_array($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Modifier un plat</h1>
    <form action="supp2.php" method="post">
        <input type="hidden" name="numpl" value="<?=$num?>">
        <label for="nom">Nom du plat</label>
        <input type="hidden" name="nompl" id="nom" value="<?=$plat["nompl"]?>" disabled>
        <label for="prix">Prix</label>
        <input type="text" name="prixpl" id="prix" value="<?=$plat["prixpl"]?>" disabled>
        <button type="submit">Modifier</button>
        <a href="liste.php">Annuler</a>
    </form>
</body>
</html>
