<?php
$cin=$_POST["cin"];
$gsm=$_POST["gsm"];
$email=$_POST["email"];
if (!isset($cin)|| !isset($gsm) || !isset($email)) {
    die("Les éléments ne sont pas insérés ");
}
