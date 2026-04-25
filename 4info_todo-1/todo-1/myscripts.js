/**
 * Trouve la valeur du bouton radio coché
 * @param {string} name Valeur de l'attribut name="..."
 * @returns La valeur du bouton radio coché, chaîne vide sinon.
 */
function getRadioValue(name) {
  const radioBtn = document.querySelector("input[type=\"radio\"][name=\"" + name + "\"]:checked");
  if (radioBtn) {
    return radioBtn.value;
  }
  return "";
}

/**
 * Supprimer tous les espaces inutiles.
 * @param {string} ch 
 * @returns chaîne sans espaces inutiles
 */
function removeSpaces(ch) {
  ch = ch.trim();
  let ch1 = "";
  for (let i = 0; i < ch.length; i++) {
    if (ch[i] != " " || (i > 0 && ch[i - 1] != " ")) {
      ch1 += ch[i];
    }
  }
  return ch1;
}

/**
 * Vérifie que la chaine ch est alphanumérique contenant des espaces 
 * et des caractères accentués
 * @param {string} ch Chaine à vérifier
 */
function estAlpha(ch) {
  const accents = "ÀàÁáÂâÃãÄäÅåÆæÇçÐðÈèÉéÊêËëÌìÍíÎîÏïÑñÒòÓóÔôÕõÖöœŒØøßÙùÚúÛûÜüÝýÞþŸÿ'";
  // TODO : à compléter
  let i=0;
  while ((i<ch.length)&&(accents.indexOf(ch[i])!=-1 || "A"<ch[i].toUpperCase()<="Z" || "1"<=ch[i]<="9")) {
    i++;
  }
  if (i==ch.length) {
    return true;
  }
  return false;
}

/**
 * Calculer le nombre de mots dans la chaine ch.
 * @param {*} ch 
 * @returns Nombre de mots
 */
function nbreWords(ch) {
  // TODO : à compléter
  if (ch=="") {
    return 0;
  }
  else{
    ch=ch+" ";
    let s=0;
    while (ch.indexOf(" ")!=-1) {
      s++;
      ch=ch.substring(0,ch.indexOf(" ")+1);
    }
  }
  return s;
}

/**
 * Vérifie que le formulaire est valide.
 * @returns booléen
 */
function addArtVerif() {
  // TODO : à compléter
}

/*****************************************************************************/

/**
 * Calculer le prix de vente Hors Taxes (HT)
 * @param {Number} prixAchat 
 * @param {Number} benefice 
 * @returns prix de vente (HT)
 */
function calcPrixVente(prixAchat, benefice) {
  // TODO : à compléter
  return 0.0;
}

/**
 * Calculer le prix de vente TTC
 * @param {Number} prixVente 
 * @param {Number} tva 
 * @returns Prix de vente (TTC)
 */
function calcPrixVenteTTC(prixVente, tva) {
  // TODO : à compléter
  return 0.0;
}

/**
 * Mise à jour des prix
 */
function updatePrix() {
  // TODO : à compléter
}