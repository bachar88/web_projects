function format(ch) {
    if (ch.indexOf("/")<0) {
        return false;
    }
    i=0;
    while (i<3 && "A"<=ch[i].toUpperCase() &&ch[i].toUpperCase()<="Z") {
        i++;
    }
    if (i<3) {
        return false;
    }
    i=4;
    while (i<8 && "0"<=ch[i] && ch[i]<="9") {
        i++;
    }
    if (i<8) {
        return false;
    }
    return true;
}
function verif1() {
    const t1=document.getElementById("t1").checked;
    const t2=document.getElementById("t2").checked;
    const num=document.getElementById("num").value;
    const cin=document.getElementById("cin").value;
    const solde=document.getElementById("sol").value;
    if (t1==false && t2==false) {
        alert("Choix obligatoire");
        return false;
    }
    if (num.length!=8 || format(num)==false) {
        return false;
    }
    if (cin.length!=8) {
        alert("CIN invalide");
        return false;
    }
    if (isNaN(solde)|| Number(solde)<0) {
        alert("solde invalide");
        return false;
    }
}
function verif2() {
    const t1=document.getElementById("t1").checked;
    const t2=document.getElementById("t2").checked;
    const num=document.getElementById("num").value;
    const ag=document.getElementById("ag").value;
    const solde=document.getElementById("mon").value;
    if (ag=="") {
        alert("Séléctionnez une agence !");
        return false;
    }
    if (t1==false && t2==false) {
        alert("Choix de type obligatoire");
        return false;
    }
    if (num.length!=8 || format(num)==false) {
        alert("Numéro invalide");
        return false;
    }
    if (solde==""||isNaN(solde)|| Number(solde)<0 ) {
        alert("montant invalide");
        return false;
    }
}

function verif3() {
    const num=document.getElementById("num").value;
    const dd=document.getElementById("dd").value;
    const df=document.getElementById("df").value;
    if (num.length!=8 || format(num)==false) {
        alert("Numéro invalide");
        return false;
    }
    if (df<dd) {
        alert("donnez une Date de fin >= date de début");
        return false;
    }
    return true;
}