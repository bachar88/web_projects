function isAlpha(ch) {
    let i = 0;
    ch = ch.toUpperCase();
    while (i < ch.length && (("A" <= ch[i] && ch[i] <= "Z") || ch[i] == " ")) {
      i++;
    }
    return i >= ch.length;
  }
  
  function verif1() {
    const cin = document.getElementById("cin").value;
    const np = document.getElementById("np").value;
    const adr = document.getElementById("adr").value;
    const code = Number(document.getElementById("code").value);
    const f1 = document.getElementById("f1").checked;
    const f2 = document.getElementById("f2").checked;
    const tran = document.getElementById("tr").value;
    if ((cin[0] != "0" && cin[0] != "1") || cin.length != 8) {
      alert("cin invalide");
      return false;
    }
    if (np.length > 100 || np.length < 10 || np.indexOf(" ") < 0 || isAlpha(np) == false) {
      alert("nom prenom invalide");
      return false;
  
    }
    if (adr.length > 100 || adr.length < 10 || adr.indexOf(" ") < 0) {
      alert("adresse invalide");
      return false;
    }
    if (code < 1000 || code > 9999) {
      alert("code invalide");
      return false;
    }
    if (f1 == false && f2 == false) {
      alert("check a radio button");
      return false;
    }
    if (tran == "") {
      alert("choisissez un transporteur");
      return false;
    }
    return true;
  }