<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<script src="controles.js"></script>
    <h1>Machine Refill</h1>
    <div>
        <form action="refill1.php" method="post">
            <div>
            <label for="mach">Machine </label>
            <select name="mach" id="mach">
                <option value="">Séléctionner</option>
                <?php
                $conn=mysqli_connect("127.0.0.1","root","","vending_machine");
                mysqli_set_charset($conn,"utf8");
                $sql="SELECT * FROM VendingMachine ;";
                $res=mysqli_query($conn,$sql); 
                $i=0;
                while ($tab=mysqli_fetch_array($res)) {
                    $i++;
                    if ($tab["HS"]==true) {
                        $ch1="(Hors Service)";
                    }
                    else{
                        $ch1="(".$tab["NbrRangVM"]." rangées)";
                    }
                    $ch=$i.") ".$tab["AdrVM"].$ch1;
                    echo"<option value=\"$tab[RefVM]\">$ch</option>";
                } ?>
            </select>
            </div>
            <div>
            <label for="boi">Boissons </label>
            <select name="boi" id="boi">
                <option value="">Séléctionner</option>
                <?php
                $sql1="SELECT * FROM boisson ;";
                $res1=mysqli_query($conn,$sql1); 
                $i=0;
                while ($tab1=mysqli_fetch_array($res1)) {
                    $i++;
                    echo"<option value=\"$tab1[RefB]\">$tab1[NomB]</option>";
                } ?>
            </select>
            </div>
            <div>
                <label for="numr">Numéro Rangée</label>
                <input type="number" name="numr" id="numr" min="1">
            </div>
            <div>
                <label for="qte">Quantité </label>
                <input type="number" name="qte" id="qte" min="1">
            </div>
            <div>
                <input type="checkbox" name="forc" id="forc" value="f"><label for="forc">Forcer le remplacement</label>
            </div>
            <div>
                <button type="submit" onclick="return verifRefill()">Refill</button>
            </div>
        </form>
    </div>
    
</body>
</html>