<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <fieldset>
        <legend>Opération sur un compte</legend>
        <form action="mouvement.php" method="post" onsubmit="return verif2()">
            <div>
                <label for="ag">Agence</label>
                <select name="ag" id="ag">
                    <option value="">Séléctionnez votre agence</option>
                    <?php
                        $conn=mysqli_connect("127.0.0.1","root","","BD<243260>");
                        $sql="SELECT * FROM agence ;";
                        $res=mysqli_query($conn,$sql);
                        while ($tab=mysqli_fetch_array($res)) {
                            echo "<option value=\"$tab[code] \">$tab[code]</option>";
                        
                    }
                    ?>
                </select>
            </div>
            <div>
                <label for="num">Numero de compte</label>
                <input type="text" name="num" id="num">
            </div>
            <div>
            <label for="type">Type de compte </label>
            <input type="radio" name="type" id="t1" value="D" >Dépot
            <input type="radio" name="type" id="t2" value="R">Retrait
            </div>
            <div>
                <label for="mon">Montant</label>
                <input type="text" name="mon" id="mon">
            </div>
            <div>
                <button type="submit">Valider</button>
                <button type="reset">Annuler</button>
            </div>
        </form>
    </fieldset>
    <script src="controles.js"></script>
</body>
</html>
