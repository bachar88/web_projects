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
 * Vérifie que la chaine ch est alphabétique contenant des espaces
 * @param {string} ch Chaine à vérifier
 */
function estAlpha(ch) {
  const accents = "ÀàÁáÂâÃãÄäÅåÆæÇçÐðÈèÉéÊêËëÌìÍíÎîÏïÑñÒòÓóÔôÕõÖöœŒØøßÙùÚúÛûÜüÝýÞþŸÿ'";
  for (let i = 0; i < ch.length; i++) {
    const valid = (ch[i] >= "0" && ch[i] <= "9") || (ch[i] == " ") ||
      (ch[i] >= "A" && ch[i] <= "Z") || (ch[i] >= "a" && ch[i] <= "z") ||
      (accents.indexOf(ch[i]) != -1);
    if (!valid) {
      return false;
    }
  }
  return true;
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
 * Calculer le nombre de mots dans la chaine ch.
 * @param {*} ch 
 * @returns Nombre de mots
 */
function nbreWords(ch) {
  ch = ch.trim();
  let nw = (ch != "") ? 1 : 0;
  for (let i = 1; i < ch.length; i++) {
    if (ch[i] != " " && ch[i - 1] == " ") {
      nw++;
    }
  }
  return nw;
}

/**
 * Vérifie que le formulaire est valide.
 * @returns booléen
 */
function addArtVerif() {
  // TODO: à compléter
  const prixAchat = Number(document.getElementById("pa").value);
  const benefice = Number(document.getElementById("ben").value);
  const cat = document.getElementById("cat").value;
  let lib= document.getElementById("lib").value;
  const qte=Number(document.getElementById("qte").value);
  const tva = Number(getRadioValue("tva"));
  if (lib=="" || cat=="" || prixAchat==0 || benefice==0 || qte==0 || tva<0.1) {
    return false;
  }
  lib=removeSpaces(lib);
  if (lib.length<5 || nbreWords(lib)<2 || estAlpha(lib)==false) {
    return false;
  }
  return true;
}

/****************************************************************************/

/**
 * Calculer le prix de vente Hors Taxes (HT)
 * @param {Number} prixAchat 
 * @param {Number} benefice 
 * @returns prix de vente (HT)
 */
function calcPrixVente(prixAchat, benefice) {
  return prixAchat * (1 + benefice / 100);
}

/**
 * Calculer le prix de vente TTC
 * @param {Number} prixVente 
 * @param {Number} tva 
 * @returns Prix de vente (TTC)
 */
function calcPrixVenteTTC(prixVente, tva) {
  return prixVente * (1 + tva);
}

/**
 * Mise à jour des prix
 */
function updatePrix() {
  // TODO: à compléter
  const prixAchat = Number(document.getElementById("pa").value);
  const benefice = Number(document.getElementById("ben").value);
  const tva = Number(getRadioValue("tva"));
  const inpVente = document.getElementById("pvh");
  const inpVenteTTC = document.getElementById("pvt");

  const prixVente = calcPrixVente(prixAchat, benefice);
  const prixVenteTTC = calcPrixVenteTTC(prixVente, tva)

  inpVente.value = prixVente.toFixed(3);
  inpVenteTTC.value = prixVenteTTC.toFixed(3);
}