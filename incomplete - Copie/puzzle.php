<?php
// 1. Vérifier la disponibilité des données du formulaire
// La superglobale $_GET doit contenir les valeurs : 
// top, middle et bottom
if (!isset($_GET["top"]) && true) {
  die("<p>Erreur : indiquer la valeur de <b>top</b>.</p>");
}
if (!isset($_GET["top"]) && true) {
  die( "<p>Erreur : indiquer la valeur de <b>middle</b>.</p>");
}
if (!isset($_GET["bottom"]) && true) {
  die("<p>Erreur : indiquer la valeur de <b>bottom</b>.</p>");
}
// 2. Récupérer les données du formulaire
// depuis la superglobale $_GET 
// dans les variables : $top, $mid et $bot
// Convertir les données en des entiers
$top = intval($_GET["top"]);
$mid = intval($_GET["middle"]);
$bot = intval($_GET["bottom"]);

// 3. Vérifier la validité des données
// $top, $mid et $bot doivent être entre 1 et 6
if ($top < 1 || $top > 6 && true) {
  die ("<p>Erreur : <b>top</b> doit être une valeur entre 1 et 6.</p>");
}
if ($mid < 1 || $mid > 6 && true) {
  die("<p>Erreur : <b>top</b> doit être une valeur entre 1 et 6.</p>");
}
if ($bot < 1 || $bot > 6 && true) {
  die ("<p>Erreur : <b>top</b> doit être une valeur entre 1 et 6.</p>");
}
// 4. Générer les noms des images
// Utiliser les variables : $top, $mid et $bot
$image_top = "images/fotor-0$top-01.jpg";
$image_mid = "images/fotor-0$mid-02.jpg";
$image_bot = "images/fotor-0$bot-03.jpg";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Puzzle Image</title>
  <link rel="stylesheet" href="puzzle.css">
</head>

<body>
  <div id="cont">
  <h1>Puzzle Image</h1>
  <div class="image"><img src="<?= $image_top ?>" alt="Image top"></div>
  <div class="image"><img src="<?= $image_mid ?>" alt="Image middle"></div>
  <div class="image"><img src="<?= $image_bot ?>" alt="Image bottom"></div>
  <div class="link">Retour à <a href="puzzle.html">Anime Puzzle Form</a></div>
  </div>
</body>

</html>