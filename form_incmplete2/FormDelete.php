<?php
$id=$_GET["id"];
$conn=mysqli_connect("127.0.0.1","root","","sti");
$sql="select * from notes where id='$id';";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res)==0) {
    die("Identifiant n'existe pas");
}
$eleve=mysqli_fetch_array($res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="delete.php" method="post">
    <div class="inp">
            <h3>Identifiant</h3>
            <input type="text" name="id" id="id" value="<?=$eleve["id"]?>" readonly>
        </div>
        <div class="inp">
            <h3>Nom & Prénom</h3>
            <input type="text" name="np" id="np" value="<?=$eleve["nom_prenom"]?>" disabled>
        </div>
        <div class="inp">
            <h3>Genre</h3>
            <label for="G">
            <input type="radio" name="genre" id="G" value="G" <?=$eleve["genre"] == "G" ? "checked" : "" ?>>Garçon</label>
            <label for="F"><input type="radio" name="genre" id="F" value="F" <?=$eleve["genre"] == "F" ? "checked" : "" ?>>Fille</label>
        </div>
        <div class="inp">
            <label for="DC1">DC1</label>
            <input type="number" name="DC1" id="DC1" min="0" max="20" step="0.25" value="<?=$eleve["dc1"]?>" disabled>
            <label for="DC2">DC2</label>
            <input type="number" name="DC2" id="DC2" min="0" max="20" step="0.25" value="<?=$eleve["dc2"]?>" disabled>
            <label for="DS">DS</label>
            <input type="number" name="DS" id="DS" min="0" max="20" step="0.25" value="<?=$eleve["ds"]?>" disabled>

        </div>
        <button type="submit">Affecter</button>
        <a href="ListeEleves.php">Annuler</a>
    </form>
</body>
</html>

    
        
        
    
