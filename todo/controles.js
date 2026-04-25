function verifRefill() {
    const mach= document.getElementById("mach").value;
    const boi=document.getElementById("boi").value;
    const num=Number(document.getElementById("numr").value);
    const qte=Number(document.getElementById("qte").value);
    if (mach=="" || boi=="") {
        alert("veuillez séléctionnez la machine ou(et) la boisson");
        return false;
        
    }
    if (num<1 || num>100 || qte<1 || qte>100) {
        alert("veulliez sasir des valeurs entre 1 et 100");
        return false;
    }
    return true;
}