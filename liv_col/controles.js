function verif1() {
    const cin= document.getElementById("cin").value;
    const np= document.getElementById("np").value;
    const adr= document.getElementById("adr").value;
    const trans= document.getElementById("tr").value;
    const f1= document.getElementById("F1").checked;
    const f2= document.getElementById("F2").checked;
    if ((cin[0]!="0" && cin[0]!="1") || cin.length!=8) {
      return false;  
    }
    if (np.lengh<10 || np.length>100||alpha(np)==false || words(np)<2 ) {
        return false;
    }
    if (adr.lengh<10 || adr.length>100 || words(adr)<2 ) {
        return false;
    }
    if (f1==false && f2==false) {
        return false;
    }
    if (trans=="") {
        return false;
    }
    return true;
}