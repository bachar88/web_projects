<?php

/**
 * Retourne le solde final d'un compte jusqu'à une date définie.
 */
function get_solde($conn, $numcpt, $fromdate = null, $todate = null)
{
  $sql = "SELECT SUM(IF(TypeOp = 'V', MontOp, -MontOp)) 
          FROM OperationsCompte 
          WHERE NumCpt = '$numcpt'";
  if ($fromdate != null) $sql .= "AND DateOp >= '$fromdate'";
  if ($todate != null) $sql .= "AND DateOp < '$todate'";
  $res = mysqli_query($conn, $sql);
  $row = mysqli_fetch_array($res);
  return $row[0];
}

/**
 * Renvoie la date de création du compte.
 */
function get_date_crea_compte($conn, $numcpt)
{
  $sql = "SELECT MIN(DateOp) FROM OperationsCompte WHERE NumCpt = '$numcpt'";
  $res = mysqli_query($conn, $sql);
  $row = mysqli_fetch_array($res);
  return $row[0];
}

/**
 * Vérifier l'existence d'un compte.
 */
function get_compte($conn, $numcpt) {
  $sql = "SELECT * 
        FROM Compte AS co, Client AS cl 
        WHERE co.CinCl = cl.CinCl AND 
          NumCpt = '$numcpt'";
  $res = mysqli_query($conn, $sql);
  if (mysqli_num_rows($res) == 0) {
    return null;
  }
  return mysqli_fetch_array($res);
}
